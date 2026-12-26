<?php

declare(strict_types=1);

namespace OlverTech\AbacatePay\Laravel;

use Illuminate\Contracts\Config\Repository;
use Illuminate\Contracts\Container\Container;
use Illuminate\Support\ServiceProvider;
use OlverTech\AbacatePay\AbacatePay;
use OlverTech\AbacatePay\Config;
use OlverTech\AbacatePay\Http\Transport;
use OlverTech\AbacatePay\Webhook\WebhookVerifier;

/**
 * Integração opcional com o Laravel: lê `config/abacatepay.php` e registra o cliente e o verificador.
 */
final class AbacatePayServiceProvider extends ServiceProvider
{
    private const string CONFIG_FILE = __DIR__ . '/../../config/abacatepay.php';

    public function register(): void
    {
        $this->mergeConfigFrom(self::CONFIG_FILE, 'abacatepay');

        $this->app->singleton(AbacatePay::class, static fn (Container $app): AbacatePay => new AbacatePay(
            new Config(
                self::setting($app, 'api_key'),
                self::setting($app, 'base_url'),
                (float) self::setting($app, 'timeout'),
                (float) self::setting($app, 'connect_timeout'),
                (int) self::setting($app, 'max_retries'),
            ),
            $app->bound(Transport::class) ? $app->make(Transport::class) : null,
        ));

        $this->app->singleton(WebhookVerifier::class, static function (Container $app): WebhookVerifier {
            return new WebhookVerifier(self::setting($app, 'webhook_secret'));
        });
    }

    public function boot(): void
    {
        $this->publishes([self::CONFIG_FILE => $this->app->configPath('abacatepay.php')], 'abacatepay-config');
    }

    private static function setting(Container $app, string $key): string
    {
        $value = $app->make(Repository::class)->get("abacatepay.{$key}");

        return is_scalar($value) ? (string) $value : '';
    }
}
