# Badge Personalizer (`local_badgepersonalizer`)

**Your name on your Moodle badge.**

Badge Personalizer writes each participant's first and last name on the image of the badge they earn.
It works with the standard Moodle badges: the badge stays official and verifiable (Open Badges),
only its image becomes personal.

## Features

- **Name inside the circle** of the badge (default) or **below** the badge; long names wrap onto two lines and
  shrink automatically, they never go beyond the badge.
- **Baked Open Badges file** created at award time with the name on the image: used by Moodle for the email
  attachment, the *Download* button of *My badges* and the backpack export.
- **Automatic awards supported** (activity / course completion): the generic file is replaced and a
  complementary email with the personalised badge attached can be sent.
- **Badge pages** (`badges/badge.php`, *My badges*, profile) show the personalised image instead of the generic one.
- **Social sharing**: Open Graph / Twitter tags point to a full 1200 x 630 image of the badge, so Facebook and
  LinkedIn show the whole badge with the name, without cropping.
- **Learner page** *My personalised badges* (link in the profile) to download the badge at any time.
- **Administration tools**: live preview, bulk regeneration of badges already issued (no email),
  resend the personalised badge to one participant.
- **No personal data stored** (Privacy API null provider): the name is added when the image is generated.
- Languages: English, French.

## Requirements

- Moodle 5.0 or later.
- PHP GD extension with FreeType.
- Names in Arabic script are not supported (GD does not join Arabic letters).

## Installation

1. *Site administration > Plugins > Install plugins*: upload the ZIP (plugin type: *Local plugin*).
2. Complete the database upgrade.
3. *Site administration > Plugins > Local plugins > Badge Personalizer*: map each template (1 to 4) to its
   Moodle badge, check the preview, choose the name position.
4. In the *Message* tab of each badge, untick *Attach badge to message* so the first email does not carry the
   generic image.
5. Open *Regenerate badges already issued* (link in the settings) to personalise the badges awarded before.

The plugin ships with four neutral sample base images (500 x 500 px, `pix/base/lab1.png` ... `lab4.png`). Replace them with
your own badge artwork of the same size and adjust the erase area and name position in the settings.

### Upgrading from `local_badgenom`

Install Badge Personalizer: its settings are copied from `local_badgenom` automatically. Then **uninstall
`local_badgenom`** (*Plugins overview > Uninstall*) so that both do not act on the same badge.

## How it works

| Moment | What happens |
| --- | --- |
| Badge awarded | `observer::badge_awarded` builds the personalised PNG, adds the Open Badges assertion (`iTXt` chunk) and stores it as the user's baked badge, replacing the generic one |
| Automatic award (completion) | Moodle has already created the generic file and sent its email; the plugin replaces the file and sends a second email with the personalised badge |
| Page display | A small script swaps the badge image with `/local/badgepersonalizer/image.php?hash=...` |
| Sharing | `before_standard_head_html_generation` adds `og:image` tags for `image.php?hash=...&format=share` |

## Settings

Position (`inside` / `below`), caption above the name, name format (LAST NAME in capitals or as entered),
colour, maximum and minimum font size, maximum width, vertical position and the rectangle of the original
text to erase, plus the optional complementary email.

## Useful URLs (administrators)

- `/local/badgepersonalizer/preview.php?slot=1&name=First LAST` - preview with a test name.
- `/local/badgepersonalizer/regenerate.php` - regenerate badges already issued.
- `/local/badgepersonalizer/resend.php?badgeid=ID&userid=ID` - resend to one participant.
- `/local/badgepersonalizer/download.php?badgeid=ID&userid=ID` - badge image of one participant.

## Changelog

- **1.5.1** - Warning in the settings when the former `local_badgenom` is still installed; neutral sample images.
- 1.5.0 - Renamed to Badge Personalizer (`local_badgepersonalizer`); English code comments and strings;
  settings taken over from `local_badgenom`.
- 1.4.6 - Name in dark blue, slightly lower.
- 1.4.x - Name inside the badge, complementary email, social sharing image, resend to one participant.

## License

GNU GPL v3 or later. Open Sans Bold font: SIL Open Font License 1.1 (`fonts/OFL.txt`).
