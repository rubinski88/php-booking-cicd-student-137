#!/usr/bin/env bash
set -euo pipefail
package_dir=$1

if [[ ! $REVISION =~ ^[0-9a-f]{40}$ ]]; then
    echo 'Expected a full Git revision' >&2
    exit 64
fi

ssh_dir=$(mktemp -d)
trap 'rm -rf -- "$ssh_dir"' EXIT
printf '%s\n' "$DEPLOY_KEY" > "$ssh_dir/key"
chmod 600 "$ssh_dir/key"
printf '%s\n' "$DEPLOY_KNOWN_HOSTS" > "$ssh_dir/known_hosts"

tar -cf - -C "$package_dir" release.tar.gz release.sha256 |
    ssh -T -o 'ProxyCommand=cloudflared access ssh --hostname %h' -i "$ssh_dir/key"         -o BatchMode=yes -o IdentitiesOnly=yes         -o StrictHostKeyChecking=yes -o UserKnownHostsFile="$ssh_dir/known_hosts"         -- "$DEPLOY_USER@$DEPLOY_HOST" /usr/local/bin/booking-deploy "$REVISION"
