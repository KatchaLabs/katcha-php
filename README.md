# PHP Katcha Library


PHP library for Katcha.
This package supports `PHP 7.3+`.

# List of contents

- [PHP Katcha Library](#PHP-Katcha-Library)
- [List of contents](#list-of-contents)
  - [Installation](#Installation)
  - [Configuration](#Configuration)
  - [How to use](#how-to-use)
    - [Widget usage](#Widget-usage)
    - [Verifying a response](#Verifying-a-response)
  - [Upgrading from 1.x](#upgrading-from-1x)
  - [Credits](#credits)
  - [License](#license)

## Installation

Require this package with composer:

```bash
composer require katcha/katcha-php
```

## Configuration

You can create a new instance by passing the SiteKey and SecretKey from your API.
You can get that at https://docs.katcha.eu/

Set `KATCHA_VERIFY_URL` in your server environment to the HTTPS verification URL supplied by your Katcha operator.

```php
use Katcha\Katcha;

$Katcha = new Katcha($siteKey, $secretKey);

// To set options like color,lang,...
$Katcha = new Katcha($siteKey, $secretKey,['lang'=>'en','theme'=>'dark']);

```

_To see available options on widget see [here](https://docs.katcha.eu#katcha-container-configuration)_

## How to use

How to use Katcha.

### Widget usage

To show the Katcha on a form, use the class to render the script tag and the widget.

```php
<?php echo $Katcha->getScript() ?>
<form method="POST">
    <?php echo $Katcha->getWidget() ?>
    <input type="submit" value="Submit" />
</form>
```

_Note: You can pass available widget options like color,lang,... into getWidget function_

### Verifying a response

After the post, use the class to verify the response.
You get true or false back:

```php
$token = $_POST['katcha-token'] ?? null;
if (is_string($token) && $Katcha->verify($token)) {
    echo "OK!";
} else {
    echo "FAILED!";
}
```

### Invisible mode

To see how invisible mode is working in this library see this [example](https://docs.katcha.eu/plugins)

## Upgrading from 1.x

When upgrading from 1.x, import the client as `Katcha\Katcha`.
Verification errors now reject the token.

## Credits

- [Katcha contributors](https://github.com/KatchaLabs/katcha-php/graphs/contributors)

## License

The MIT License (MIT). Please see [License File](LICENSE) for more information.
