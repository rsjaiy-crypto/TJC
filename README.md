# The Jaiye Concierge

WordPress theme for thejaiyeconcierge.com. Version 4 is the January 2027 redesign.

**Pushing to `main` updates the live site.** Work on a branch and let Steph approve the merge.

## Going live

1. Take a backup of the site in IONOS.
2. Merge the branch into `main`. The theme updates itself and adds the pages it needs.
3. Clear the site cache.
4. In WordPress, open **Settings > Concierge site** and add the Klaviyo key and list ID.
5. Send a test through each form and check the email arrives.

To go back, revert the merge on `main`. The old pages (Membership, Contact) are never deleted.

## Where things are

| What | Where |
| --- | --- |
| Links to forms, email addresses, Klaviyo, Analytics | WordPress: Settings > Concierge site |
| Form messages and sign-ups | WordPress: Messages |
| Lists: quotes, life areas, levels, Polaroids, partner logos | `inc/content.php` |
| Reviews on Client Love | `tjc_love()` in `inc/content.php` |
| Page wording | `front-page.php` and `page-{address}.php` |
| Photos | `assets/img`, two sizes each, listed in `inc/photos.php` |
| Colours, fonts, spacing | top of `style.css` |

## Good to know

- `page-{slug}.php` files match page addresses. Changing a page's address unhooks its design.
- `inc/setup.php` adds missing pages once. Raise `TJC_SETUP` to run it again.
- `/membership/` goes to The Enjoyment Club, `/contact/` to the end of Questions.
- The Blog link appears by itself once a post is published.
- Notes made with `tjc_private_note()` show only to administrators. Two in Terms are for the solicitor.
- Forms have no nonce because pages may be cached. They use a hidden trap field and a limit per visitor.
- The cookie banner only appears when an Analytics ID is set.
- Terms must keep a working link to `/leave-the-club/`: members who join online need a way to leave online.
- UK spelling, no em dashes. Coral is for small accents and handwritten notes, never on sage.
- Never name DMC partners on the site.
