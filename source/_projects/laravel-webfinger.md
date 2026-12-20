---
title: Laravel Webfinger
icon: source-code-square
url: https://github.com/trovster/laravel-webfinger
era: "senior"
date: 2023-02-12
summary: "A simple Laravel package to create an ActivityPub webfinger profile."
notes: ""
tools:
    - Laravel
tags:
    - Laravel
    - Package
    - Open Source
enabled: true
order: 7
---
A Laravel package to create a [WebFinger](https://webfinger.net) profile, which
attaches information to an email address or other online resource. Add your
Mastodon instance and username to the `.env` file, and the JSON profile is
available at `/.well-known/webfinger`. The resource can be extended to add extra
information.
