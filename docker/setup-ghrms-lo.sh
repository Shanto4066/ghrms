#!/bin/bash
# One-time host setup for http://ghrms.lo (run with sudo)
set -e

cp /home/gb053/Projects/MPc/docker/ghrms-proxy.conf /etc/httpd/conf.d/ghrms-proxy.conf
rm -f /etc/httpd/conf.d/mpc-proxy.conf

if ! grep -q 'ghrms\.lo' /etc/hosts; then
  if grep -q '127.0.0.1 bluesky.lo' /etc/hosts; then
    sed -i '/127.0.0.1 bluesky.lo/s/$/ ghrms.lo/' /etc/hosts
  else
    echo '127.0.0.1 ghrms.lo' >> /etc/hosts
  fi
fi

apachectl configtest
systemctl reload httpd

echo "Done. Open http://ghrms.lo (container must be up on 8089)"
