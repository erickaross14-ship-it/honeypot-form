#!/bin/bash
# push-to-github.sh
# Run this script once to create the repo and push all files.
#
# Usage:
#   bash push-to-github.sh YOUR_GITHUB_USERNAME YOUR_GITHUB_TOKEN

set -e

USERNAME=$1
TOKEN=$2
REPO="honeypot-form"

if [ -z "$USERNAME" ] || [ -z "$TOKEN" ]; then
  echo "Usage: bash push-to-github.sh YOUR_USERNAME YOUR_TOKEN"
  exit 1
fi

echo "→ Creating repository '$REPO' on GitHub..."
curl -s -o /dev/null -w "%{http_code}" \
  -X POST \
  -H "Authorization: token $TOKEN" \
  -H "Accept: application/vnd.github.v3+json" \
  https://api.github.com/user/repos \
  -d "{\"name\":\"$REPO\",\"description\":\"Contact form with honeypot spam trap — HTML, CSS, JS & PHP\",\"private\":false}"

echo ""
echo "→ Initialising git and pushing files..."

git init
git add .
git commit -m "Initial commit: honeypot contact form"
git branch -M main
git remote add origin https://$USERNAME:$TOKEN@github.com/$USERNAME/$REPO.git
git push -u origin main

echo ""
echo "✓ Done! Your repo is live at:"
echo "  https://github.com/$USERNAME/$REPO"
