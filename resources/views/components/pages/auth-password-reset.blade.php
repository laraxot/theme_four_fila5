{{-- ForgotPasswordWidget ha solo il modulo: titolo (h1) e introduzione li mette la pagina. --}}
<x-pub_theme::pages.auth-card
    :title="__('user::password_recovery.title')"
    :intro="__('user::password_recovery.intro')"
>
    @livewire(\Modules\User\Filament\Widgets\Auth\ForgotPasswordWidget::class)
</x-pub_theme::pages.auth-card>
