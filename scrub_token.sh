#!/bin/sh
find . -type f -not -path './.git/*' -exec sed -i 's/YOUR_POSTMARK_TOKEN_HERE/YOUR_POSTMARK_TOKEN_HERE/g' {} +
