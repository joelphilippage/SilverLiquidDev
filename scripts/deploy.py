#!/usr/bin/env python3
"""Deploy the theme in src/ to the live site's theme folder over FTP, FTPS, or SFTP.

Only files that changed since the last successful deploy are uploaded. A hash of
every uploaded file is kept in .deploy-state.json, so each run sends only what changed.

Usage (from the repo root):
    python scripts/deploy.py            # upload changed files
    python scripts/deploy.py --dry-run  # list what would be uploaded, upload nothing
    python scripts/deploy.py --full     # upload every file, ignoring the saved state
    python scripts/deploy.py --delete   # also remove remote files that no longer exist in src/

Connection settings come from deploy.properties in the repo root (copy
deploy.properties.example). That file holds a password and is gitignored.
"""

import argparse
import ftplib
import getpass
import os
import hashlib
import json
import posixpath
import sys
from pathlib import Path

ROOT = Path(__file__).resolve().parent.parent
SRC = ROOT / "src"
CONFIG = ROOT / "deploy.properties"
STATE = ROOT / ".deploy-state.json"

SKIP_NAMES = {".DS_Store", "Thumbs.db"}


def load_config():
    if not CONFIG.exists():
        sys.exit(
            f"Missing {CONFIG.name}. Copy deploy.properties.example to deploy.properties "
            "and fill in your server details."
        )
    cfg = {}
    for raw in CONFIG.read_text(encoding="utf-8").splitlines():
        line = raw.strip()
        if not line or line.startswith("#") or "=" not in line:
            continue
        key, value = line.split("=", 1)
        cfg[key.strip()] = value.strip()

    cfg["protocol"] = cfg.get("protocol", "ftps").lower()
    if cfg["protocol"] not in ("ftp", "ftps", "sftp"):
        sys.exit("protocol must be ftp, ftps, or sftp")
    for key in ("host", "username", "remote_path"):
        if not cfg.get(key):
            sys.exit(f"{CONFIG.name}: '{key}' is required")
    default_port = "22" if cfg["protocol"] == "sftp" else "21"
    cfg["port"] = int(cfg.get("port") or default_port)
    if cfg.get("key_file"):
        cfg["key_file"] = os.path.expanduser(cfg["key_file"])
        if cfg["protocol"] != "sftp":
            sys.exit("key_file only works with protocol=sftp")
        if not os.path.isfile(cfg["key_file"]):
            sys.exit(f"{CONFIG.name}: key_file not found: {cfg['key_file']}")
    elif not cfg.get("password"):
        cfg["password"] = getpass.getpass(f"Password for {cfg['username']}@{cfg['host']}: ")
    cfg["remote_path"] = cfg["remote_path"].rstrip("/")
    return cfg


def local_files():
    """Map of relative posix path -> sha1 for every file in src/."""
    files = {}
    for path in sorted(SRC.rglob("*")):
        if not path.is_file() or path.name in SKIP_NAMES or path.name.startswith(".git"):
            continue
        rel = path.relative_to(SRC).as_posix()
        files[rel] = hashlib.sha1(path.read_bytes()).hexdigest()
    return files


def upload_order(paths):
    # Assets first, PHP next, style.css last, so a half-finished deploy never
    # serves new templates against a stylesheet that doesn't match them.
    def key(p):
        if p == "style.css":
            return (3, p)
        if p.endswith(".php"):
            return (2, p)
        return (1, p)

    return sorted(paths, key=key)


class FTPTarget:
    def __init__(self, cfg):
        cls = ftplib.FTP_TLS if cfg["protocol"] == "ftps" else ftplib.FTP
        self.ftp = cls()
        self.ftp.connect(cfg["host"], cfg["port"], timeout=30)
        self.ftp.login(cfg["username"], cfg["password"])
        if cfg["protocol"] == "ftps":
            self.ftp.prot_p()  # encrypt file transfers, not just the login
        self.home = self.ftp.pwd()  # relative remote paths resolve from here
        self.made = set()

    def ensure_dir(self, remote_dir):
        parts = remote_dir.strip("/").split("/")
        path = "/" if remote_dir.startswith("/") else ""
        for part in parts:
            path = posixpath.join(path, part) if path else part
            if path in self.made:
                continue
            try:
                self.ftp.mkd(path)
            except ftplib.error_perm:
                pass  # already exists
            self.made.add(path)

    def upload(self, local, remote):
        self.ensure_dir(posixpath.dirname(remote))
        with open(local, "rb") as fh:
            self.ftp.storbinary(f"STOR {remote}", fh)

    def delete(self, remote):
        try:
            self.ftp.delete(remote)
        except ftplib.error_perm as exc:
            print(f"  ! could not delete {remote}: {exc}")

    def check_theme_dir(self, remote_path):
        try:
            self.ftp.cwd(remote_path)
            return True
        except ftplib.error_perm:
            return False
        finally:
            self.ftp.cwd(self.home)

    def close(self):
        try:
            self.ftp.quit()
        except Exception:
            self.ftp.close()


class SFTPTarget:
    def __init__(self, cfg):
        try:
            import paramiko
        except ImportError:
            sys.exit("SFTP needs the paramiko package. Install it with:  python -m pip install paramiko")
        self.transport = paramiko.Transport((cfg["host"], cfg["port"]))
        if cfg.get("key_file"):
            key = paramiko.PKey.from_path(cfg["key_file"]) if hasattr(paramiko.PKey, "from_path") else paramiko.Ed25519Key.from_private_key_file(cfg["key_file"])
            self.transport.connect(username=cfg["username"], pkey=key)
        else:
            self.transport.connect(username=cfg["username"], password=cfg["password"])
        self.sftp = paramiko.SFTPClient.from_transport(self.transport)
        self.made = set()

    def ensure_dir(self, remote_dir):
        parts = remote_dir.strip("/").split("/")
        path = "/" if remote_dir.startswith("/") else ""
        for part in parts:
            path = posixpath.join(path, part) if path else part
            if path in self.made:
                continue
            try:
                self.sftp.stat(path)
            except IOError:
                self.sftp.mkdir(path)
            self.made.add(path)

    def upload(self, local, remote):
        self.ensure_dir(posixpath.dirname(remote))
        self.sftp.put(str(local), remote)

    def delete(self, remote):
        try:
            self.sftp.remove(remote)
        except IOError as exc:
            print(f"  ! could not delete {remote}: {exc}")

    def check_theme_dir(self, remote_path):
        try:
            self.sftp.stat(remote_path)
            return True
        except IOError:
            return False

    def close(self):
        self.sftp.close()
        self.transport.close()


def main():
    parser = argparse.ArgumentParser(description=__doc__, formatter_class=argparse.RawDescriptionHelpFormatter)
    parser.add_argument("--dry-run", action="store_true", help="list changes without uploading")
    parser.add_argument("--full", action="store_true", help="upload every file")
    parser.add_argument("--delete", action="store_true", help="delete remote files removed from src/")
    args = parser.parse_args()

    cfg = load_config()
    current = local_files()
    # State is kept per server + folder, so deploying to a different target starts fresh.
    target_key = f"{cfg['protocol']}://{cfg['username']}@{cfg['host']}:{cfg['port']}/{cfg['remote_path']}"
    all_state = json.loads(STATE.read_text(encoding="utf-8")) if STATE.exists() else {}
    previous = {} if args.full else all_state.get(target_key, {})

    def save(files):
        all_state[target_key] = files
        STATE.write_text(json.dumps(all_state, indent=1, sort_keys=True), encoding="utf-8")

    changed = upload_order([p for p, h in current.items() if previous.get(p) != h])
    removed = sorted(p for p in previous if p not in current) if args.delete else []

    target_desc = f"{cfg['protocol']}://{cfg['host']}{'' if cfg['remote_path'].startswith('/') else '/'}{cfg['remote_path']}"
    print(f"Deploying src/ -> {target_desc}")
    if not changed and not removed:
        print("Nothing to upload. The live theme already matches src/.")
        return

    for p in changed:
        print(f"  + {p}")
    for p in removed:
        print(f"  - {p}")
    if args.dry_run:
        print(f"Dry run: {len(changed)} to upload, {len(removed)} to delete.")
        return

    target = SFTPTarget(cfg) if cfg["protocol"] == "sftp" else FTPTarget(cfg)
    try:
        if not target.check_theme_dir(cfg["remote_path"]):
            sys.exit(
                f"Remote folder '{cfg['remote_path']}' was not found. Check remote_path in "
                f"{CONFIG.name}; it should be the existing turn-da-page theme folder."
            )
        done = dict(previous)
        for i, rel in enumerate(changed, 1):
            print(f"[{i}/{len(changed)}] {rel}")
            target.upload(SRC / rel, f"{cfg['remote_path']}/{rel}")
            done[rel] = current[rel]
            save(done)
        for rel in removed:
            print(f"delete {rel}")
            target.delete(f"{cfg['remote_path']}/{rel}")
            done.pop(rel, None)
        save(done)
    finally:
        target.close()

    print(f"Done: {len(changed)} uploaded, {len(removed)} deleted.")
    print("Remember to purge the WP-Optimize cache (WP admin bar > Purge cache) to see the changes.")


if __name__ == "__main__":
    main()
