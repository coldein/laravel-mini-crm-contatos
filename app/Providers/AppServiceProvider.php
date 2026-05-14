<?php

declare(strict_types=1);

namespace App\Providers;

use App\Application\Ports\ClockInterface;
use App\Application\Ports\ContactRepositoryInterface;
use App\Application\Ports\ContactScoreProcessedNotifierInterface;
use App\Application\Ports\ProcessContactScoreJobDispatcherInterface;
use App\Application\Ports\ScoreProcessingDelayInterface;
use App\Application\Ports\SleeperInterface;
use App\Domain\Score\Rules\BrazilEmailRule;
use App\Domain\Score\Rules\CorporateEmailRule;
use App\Domain\Score\Rules\FullNameRule;
use App\Domain\Score\Rules\OtherStatePhoneRule;
use App\Domain\Score\Rules\SaoPauloPhoneRule;
use App\Domain\Score\ScoreCalculatorService;
use App\Infrastructure\Bus\LaravelProcessContactScoreJobDispatcher;
use App\Infrastructure\Clock\SystemClock;
use App\Infrastructure\Concurrency\NativeSleeper;
use App\Infrastructure\Config\ConfigScoreProcessingDelay;
use App\Infrastructure\Events\ContactScoreProcessed;
use App\Infrastructure\Eloquent\Models\ContactModel;
use App\Infrastructure\Eloquent\Observers\ContactModelObserver;
use App\Infrastructure\Listeners\BroadcastContactScoreListener;
use App\Infrastructure\Listeners\LogContactScoreListener;
use App\Infrastructure\Notifications\LaravelContactScoreProcessedNotifier;
use App\Infrastructure\Persistence\ContactRepositoryEloquent;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(ContactRepositoryInterface::class, ContactRepositoryEloquent::class);
        $this->app->bind(ClockInterface::class, SystemClock::class);
        $this->app->bind(SleeperInterface::class, NativeSleeper::class);
        $this->app->bind(ContactScoreProcessedNotifierInterface::class, LaravelContactScoreProcessedNotifier::class);
        $this->app->bind(ProcessContactScoreJobDispatcherInterface::class, LaravelProcessContactScoreJobDispatcher::class);

        $this->app->singleton(ScoreProcessingDelayInterface::class, function ($app): ScoreProcessingDelayInterface {
            $seconds = (int) $app['config']->get('contacts.score_processing_delay_seconds', 1);

            return new ConfigScoreProcessingDelay($seconds);
        });

        $this->app->singleton(ScoreCalculatorService::class, static fn (): ScoreCalculatorService => new ScoreCalculatorService([
            new CorporateEmailRule,
            new BrazilEmailRule,
            new FullNameRule,
            new SaoPauloPhoneRule,
            new OtherStatePhoneRule,
        ]));
    }

    public function boot(): void
    {
        ContactModel::observe(ContactModelObserver::class);

        Event::listen(ContactScoreProcessed::class, LogContactScoreListener::class);
        Event::listen(ContactScoreProcessed::class, BroadcastContactScoreListener::class);
    }
}
