@extends('layouts.app')

@section('title', 'Investor Dashboard')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
@endpush

@section('content')

<div class="dashboard">

    <!--==================================
        Background Decorations
    ===================================-->

    <div class="dashboard-bg">

        <div class="bg-circle one"></div>
        <div class="bg-circle two"></div>

        <div class="floating-egg egg1">🥚</div>
        <div class="floating-egg egg2">🥚</div>
        <div class="floating-egg egg3">🥚</div>

    </div>

    <div class="container">

        <!--==================================
            HERO
        ===================================-->

        <section class="dashboard-hero">

            <div class="hero-left">

                <span class="welcome-badge">

                    👋 Welcome Back

                </span>

                <h1>

                    {{ auth()->user()->name }}

                </h1>

                <p>

                    Your digital farm is growing nicely.
                    Your hens are producing eggs today and your
                    investment portfolio continues to grow.

                </p>

            </div>

            <div class="hero-right">

                <div class="today-card">

                    <div class="today-icon">

                        🥚

                    </div>

                    <div>

                        <h2>

                            18

                        </h2>

                        <span>

                            Eggs Collected Today

                        </span>

                    </div>

                </div>

            </div>

        </section>

        <!--==================================
            WALLET OVERVIEW
        ===================================-->

        <section class="wallet-grid">

            <div class="wallet-card wallet-main">

                <span class="wallet-title">

                    Available Wallet

                </span>

                <h2>

                    M{{ number_format($wallet->balance ?? 0,2) }}

                </h2>

                <p>

                    Ready for withdrawal or reinvestment

                </p>

                <div class="wallet-actions">

                    <a href="/deposits"
                       class="btn-primary">

                        Deposit

                    </a>

                    <a href="#"
                       class="btn-outline">

                        Withdraw

                    </a>

                </div>

            </div>

            <div class="wallet-card stat">

                <div class="stat-icon">

                    🐔

                </div>

                <h3>

                    {{ $investments->count() }}

                </h3>

                <span>

                    Active Hens

                </span>

            </div>

            <div class="wallet-card stat">

                <div class="stat-icon">

                    🥚

                </div>

                <h3>

                    18

                </h3>

                <span>

                    Today's Eggs

                </span>

            </div>

            <div class="wallet-card stat">

                <div class="stat-icon">

                    🧺

                </div>

                <h3>

                    8 / 12

                </h3>

                <span>

                    Tray Progress

                </span>

            </div>

        </section>

        <!--==================================
            DASHBOARD STATS
        ===================================-->

        <section class="dashboard-stats">

            <div class="dashboard-stat">

                <span>

                    Daily Earnings

                </span>

                <h2>

                    M420.00

                </h2>

            </div>

            <div class="dashboard-stat">

                <span>

                    Monthly Earnings

                </span>

                <h2>

                    M12,430

                </h2>

            </div>

            <div class="dashboard-stat">

                <span>

                    Completed Trays

                </span>

                <h2>

                    14

                </h2>

            </div>

            <div class="dashboard-stat">

                <span>

                    Referral Earnings

                </span>

                <h2>

                    M860

                </h2>

            </div>

        </section>

        <!--==================================
            QUICK ACTIONS
        ===================================-->

        <section class="quick-actions">

            <a href="/deposits"
               class="action-card">

                <div class="action-icon">

                    💳

                </div>

                <h4>

                    Deposit

                </h4>

                <span>

                    Fund your wallet

                </span>

            </a>

            <a href="#"
               class="action-card">

                <div class="action-icon">

                    💸

                </div>

                <h4>

                    Withdraw

                </h4>

                <span>

                    Transfer your earnings

                </span>

            </a>

            <a href="#available-hens"
               class="action-card">

                <div class="action-icon">

                    🐔

                </div>

                <h4>

                    Buy Hen

                </h4>

                <span>

                    Grow your flock

                </span>

            </a>

            <a href="#"
               class="action-card">

                <div class="action-icon">

                    🔄

                </div>

                <h4>

                    Reinvest

                </h4>

                <span>

                    Compound your earnings

                </span>

            </a>

        </section>

        <!--==================================
            AVAILABLE HENS
            (Continue in Part 2)
        ===================================-->

                <!--==================================
            AVAILABLE HENS
        ===================================-->

        <section id="available-hens" class="dashboard-section">

            <div class="section-header">

                <div>

                    <span class="section-tag">
                        Marketplace
                    </span>

                    <h2>
                        🐔 Available Hens
                    </h2>

                </div>

                <a href="#" class="view-all">

                    View All →

                </a>

            </div>

            <div class="hens-grid">

                @foreach($packages as $package)

                    @php

                        $name = strtolower($package->name);

                        $image = match($name){

                            'small' => 'small-hen.png',

                            'medium' => 'medium-hen.png',

                            'large' => 'large-hen.png',

                            default => 'xl-hen.png'

                        };

                        $daily = $package->daily_return_percent
                                    ?? $package->weekly_return_percent
                                    ?? 0.70;

                    @endphp

                    <div class="hen-card {{ $loop->last ? 'featured' : '' }}">

                        @if($loop->last)

                            <div class="featured-tag">

                                ⭐ Recommended

                            </div>

                        @endif

                        <div class="hen-image">

                            <img
                                src="{{ asset('images/'.$image) }}"
                                alt="{{ $package->name }} Hen">

                        </div>

                        <div class="hen-title">

                            <h3>

                                {{ $package->name }} Hen

                            </h3>

                            <p>

                                Healthy digital hen producing eggs
                                every day.

                            </p>

                        </div>

                        <div class="hen-details">

                            <div class="detail">

                                <span>

                                    Investment

                                </span>

                                <strong>

                                    M{{ number_format($package->price,2) }}

                                </strong>

                            </div>

                            <div class="detail">

                                <span>

                                    Daily Egg

                                </span>

                                <strong>

                                    {{ number_format($daily,2) }}%

                                </strong>

                            </div>

                            <div class="detail">

                                <span>

                                    Egg Tray

                                </span>

                                <strong>

                                    12 Eggs

                                </strong>

                            </div>

                            <div class="detail">

                                <span>

                                    Status

                                </span>

                                <strong class="text-success">

                                    Available

                                </strong>

                            </div>

                        </div>

                        <div class="tray-preview">

                            <div class="tray-header">

                                <span>

                                    Example Tray

                                </span>

                                <span>

                                    0 / 12

                                </span>

                            </div>

                            <div class="tray-progress">

                                <div class="tray-fill"
                                     style="width:20%;"></div>

                            </div>

                            <div class="egg-preview">

                                @for($i=1;$i<=12;$i++)

                                    <span class="egg-slot">

                                        🥚

                                    </span>

                                @endfor

                            </div>

                        </div>

                        <div class="hen-footer">

                            <div class="earning-info">

                                <small>

                                    Estimated Daily Earnings

                                </small>

                                <strong>

                                    M{{ number_format(($package->price * ($daily / 100)),2) }}

                                </strong>

                            </div>

                            <form method="POST"
                                  action="{{ route('invest.package',$package->id) }}">

                                @csrf

                                <button
                                    class="btn-buy-hen">

                                    Buy Hen

                                </button>

                            </form>

                        </div>

                    </div>

                @endforeach

            </div>

        </section>


        <!--==================================
            MY DIGITAL FARM
        ===================================-->

        <section class="dashboard-section">

            <div class="section-header">

                <div>

                    <span class="section-tag">

                        Portfolio

                    </span>

                    <h2>

                        🐔 My Digital Farm

                    </h2>

                </div>

            </div>

            @if($investments->count())

                <div class="flock-grid">

                    @foreach($investments as $investment)

                        @php

                            $progress = rand(10,90);

                            $eggs = floor(($progress/100)*12);

                        @endphp

                        <div class="flock-card">

                            <div class="flock-top">

                                <div class="flock-avatar">

                                    🐔

                                </div>

                                <div>

                                    <h3>

                                        {{ $investment->package->name }} Hen

                                    </h3>

                                    <span>

                                        {{ ucfirst($investment->status) }}

                                    </span>

                                </div>

                            </div>

                            <div class="flock-stats">

                                <div>

                                    <span>

                                        Investment

                                    </span>

                                    <strong>

                                        M{{ number_format($investment->amount,2) }}

                                    </strong>

                                </div>

                                <div>

                                    <span>

                                        Eggs Today

                                    </span>

                                    <strong>

                                        M{{ number_format($investment->profit,2) }}

                                    </strong>

                                </div>

                            </div>

                            <div class="tray-header">

                                <span>

                                    Egg Tray

                                </span>

                                <span>

                                    {{ $eggs }}/12 Eggs

                                </span>

                            </div>

                            <div class="tray-progress">

                                <div class="tray-fill"
                                     style="width:{{ $progress }}%">

                                </div>

                            </div>

                            <div class="egg-preview">

                                @for($i=1;$i<=12;$i++)

                                    <span class="egg-slot {{ $i <= $eggs ? 'filled' : '' }}">

                                        🥚

                                    </span>

                                @endfor

                            </div>

                            <div class="next-egg">

                                <div>

                                    <small>

                                        Next Egg

                                    </small>

                                    <strong>

                                        05h 14m

                                    </strong>

                                </div>

                                <div>

                                    <small>

                                        Tray Completion

                                    </small>

                                    <strong>

                                        {{ $progress }}%

                                    </strong>

                                </div>

                            </div>

                            <div class="flock-actions">

                                <a href="#"
                                   class="btn-outline">

                                    View

                                </a>

                                <a href="#"
                                   class="btn-primary">

                                    Reinvest

                                </a>

                            </div>

                        </div>

                    @endforeach

                </div>

            @else

                <div class="empty-state">

                    <div class="empty-icon">

                        🐔

                    </div>

                    <h3>

                        Your farm is empty

                    </h3>

                    <p>

                        Buy your first digital hen to begin
                        collecting eggs every day.

                    </p>

                    <a href="#available-hens"
                       class="btn-primary">

                        Buy Your First Hen

                    </a>

                </div>

            @endif

        </section>

        <!--==================================
            EGG COLLECTION
        ==================================-->

        <section class="dashboard-section">

            <div class="section-header">

                <div>

                    <span class="section-tag">

                        Daily Production

                    </span>

                    <h2>

                        🥚 Egg Collection

                    </h2>

                </div>

            </div>

            <div class="egg-history-grid">

                <div class="history-card">

                    <h3>

                        Today's Collection

                    </h3>

                    <div class="egg-count">

                        18 Eggs

                    </div>

                    <div class="egg-list">

                        @for($i=1;$i<=18;$i++)

                            <span>🥚</span>

                        @endfor

                    </div>

                </div>

                <div class="history-card">

                    <h3>

                        Weekly Eggs

                    </h3>

                    <canvas id="weeklyEggChart"></canvas>

                </div>

            </div>

        </section>



        <!--==================================
    RECENT TRANSACTIONS
===================================-->

<section class="dashboard-section">

    <div class="section-header">

        <div>

            <span class="section-tag">

                Wallet

            </span>

            <h2>

                💰 Recent Transactions

            </h2>

        </div>

        <a href="#">

            View All

        </a>

    </div>

    <div class="transaction-list">

        @forelse($walletTransactions ?? [] as $transaction)

        @php

            $positive = in_array($transaction->type,['deposit','profit','bonus']);

            $icon = match($transaction->type){

                'deposit' => '💳',

                'withdrawal' => '💸',

                'profit' => '🥚',

                'investment' => '🐔',

                default => '💰'

            };

        @endphp

        <div class="transaction-card">

            <div class="transaction-icon">

                {{ $icon }}

            </div>

            <div class="transaction-content">

                <h4>

                    {{ ucfirst($transaction->type) }}

                </h4>

                <small>

                    {{ $transaction->created_at->diffForHumans() }}

                </small>

            </div>

            <div class="transaction-amount">

                <strong class="{{ $positive ? 'positive' : 'negative' }}">

                    {{ $positive ? '+' : '-' }}

                    M{{ number_format($transaction->amount,2) }}

                </strong>

                <span>

                    {{ ucfirst($transaction->status) }}

                </span>

            </div>

        </div>

        @empty

        <div class="empty-state">

            <div class="empty-icon">

                💰

            </div>

            <h3>

                No Transactions Yet

            </h3>

            <p>

                Your deposits, egg earnings and withdrawals will appear here.

            </p>

        </div>

        @endforelse

    </div>

</section>



        <!--==================================
            EARNINGS SUMMARY
        ==================================-->

        <section class="dashboard-section">

            <div class="section-header">

                <div>

                    <span class="section-tag">

                        Performance

                    </span>

                    <h2>

                        📈 Earnings Overview

                    </h2>

                </div>

            </div>

            <div class="earnings-grid">

                <div class="earning-card">

                    <span>

                        Today

                    </span>

                    <h2>

                        M420

                    </h2>

                </div>

                <div class="earning-card">

                    <span>

                        This Week

                    </span>

                    <h2>

                        M2,840

                    </h2>

                </div>

                <div class="earning-card">

                    <span>

                        This Month

                    </span>

                    <h2>

                        M12,430

                    </h2>

                </div>

                <div class="earning-card">

                    <span>

                        Lifetime

                    </span>

                    <h2>

                        M48,920

                    </h2>

                </div>

            </div>

        </section>



        <!--==================================
            REFERRALS
        ==================================-->

        <section class="dashboard-section">

            <div class="section-header">

                <div>

                    <span class="section-tag">

                        Referral Program

                    </span>

                    <h2>

                        👥 Invite Friends

                    </h2>

                </div>

            </div>

            <div class="referral-card">

                <div>

                    <h3>

                        Referral Earnings

                    </h3>

                    <h1>

                        M860.00

                    </h1>

                    <p>

                        Invite friends and earn bonuses whenever they
                        grow their digital farms.

                    </p>

                </div>

                <div class="referral-link">

                    <input
                        type="text"
                        readonly
                        value="{{ url('/register?ref='.auth()->user()->id) }}">

                    <button>

                        Copy Link

                    </button>

                </div>

            </div>

        </section>



        <!--==================================
            ACTIVITY TIMELINE
        ==================================-->

        <section class="dashboard-section">

            <div class="section-header">

                <div>

                    <span class="section-tag">

                        Activity

                    </span>

                    <h2>

                        🔔 Recent Activity

                    </h2>

                </div>

            </div>

            <div class="timeline">

                <div class="timeline-item">

                    <div class="timeline-icon">

                        🥚

                    </div>

                    <div>

                        <h4>

                            Your Large Hen produced an egg.

                        </h4>

                        <small>

                            10 minutes ago

                        </small>

                    </div>

                </div>

                <div class="timeline-item">

                    <div class="timeline-icon">

                        🐔

                    </div>

                    <div>

                        <h4>

                            Medium Hen purchased successfully.

                        </h4>

                        <small>

                            Yesterday

                        </small>

                    </div>

                </div>

                <div class="timeline-item">

                    <div class="timeline-icon">

                        💰

                    </div>

                    <div>

                        <h4>

                            Withdrawal completed.

                        </h4>

                        <small>

                            2 days ago

                        </small>

                    </div>

                </div>

            </div>

        </section>

        <!--==================================
            FARM TIPS
        ==================================-->

        <section class="dashboard-section">

            <div class="section-header">

                <div>

                    <span class="section-tag">

                        Farm Tips

                    </span>

                    <h2>

                        🌱 Grow Your Farm

                    </h2>

                </div>

            </div>

            <div class="tips-grid">

                <div class="tip-card">

                    <div class="tip-icon">

                        🐣

                    </div>

                    <h3>

                        Start Small

                    </h3>

                    <p>

                        Begin with one hen and reinvest your eggs to
                        steadily build a larger digital farm.

                    </p>

                </div>

                <div class="tip-card">

                    <div class="tip-icon">

                        🥚

                    </div>

                    <h3>

                        Complete Trays

                    </h3>

                    <p>

                        A full tray allows you to withdraw or reinvest
                        your earnings into additional hens.

                    </p>

                </div>

                <div class="tip-card">

                    <div class="tip-icon">

                        🚀

                    </div>

                    <h3>

                        Grow Faster

                    </h3>

                    <p>

                        Upgrade to larger hens to increase your daily
                        egg production and maximize returns.

                    </p>

                </div>

            </div>

        </section>



        <!--==================================
            SUPPORT
        ==================================-->

        <section class="dashboard-section">

            <div class="support-card">

                <div>

                    <h2>

                        Need Help?

                    </h2>

                    <p>

                        Our support team is available to assist you with
                        deposits, withdrawals, investments and your
                        digital farm.

                    </p>

                </div>

                <div class="support-buttons">

                    <a href="#" class="btn-outline">

                        Help Centre

                    </a>

                    <a href="#" class="btn-primary">

                        Contact Support

                    </a>

                </div>

            </div>

        </section>

    </div>

</div>

<!--==================================
    DASHBOARD FOOTER
===================================-->

<footer class="dashboard-footer">

    <div class="footer-left">

        <img src="{{ asset('images/logo.png') }}"
             alt="Invexorite Wealth"
             class="footer-logo">

        <div>

            <h4>Invexorite Wealth</h4>

            <small>
                Grow Your Wealth. One Egg at a Time.
            </small>

        </div>

    </div>

    <div class="footer-center">

        <p>

            Last Login

            <strong>

                {{ auth()->user()->last_login_at?->diffForHumans() ?? 'Today' }}

            </strong>

        </p>

    </div>

    <div class="footer-right">

        <a href="#">
            Support
        </a>

        <a href="#">
            Privacy
        </a>

        <form method="POST"
              action="{{ route('logout') }}">

            @csrf

            <button type="submit"
                    class="btn-logout">

                <i class="fas fa-right-from-bracket"></i>

                Logout

            </button>

        </form>

    </div>

</footer>

<!--==================================
    MOBILE BOTTOM NAVIGATION
===================================-->

<nav class="mobile-nav">

    <a href="#" class="active">

        <i class="fas fa-home"></i>

        <span>

            Home

        </span>

    </a>

    <a href="#available-hens">

        <i class="fas fa-dove"></i>

        <span>

            Hens

        </span>

    </a>

    <a href="/deposits">

        <i class="fas fa-wallet"></i>

        <span>

            Wallet

        </span>

    </a>

    <a href="#">

        <i class="fas fa-coins"></i>

        <span>

            Earnings

        </span>

    </a>

    <a href="#">

        <i class="fas fa-user"></i>

        <span>

            Profile

        </span>

    </a>

</nav>



<!--==================================
    FLOATING ACTION BUTTON
===================================-->

<a href="#available-hens"

   class="floating-buy">

    <i class="fas fa-plus"></i>

</a>



<!--==================================
    NOTIFICATION DRAWER
===================================

<div class="notification-drawer">

    <div class="notification-header">

        <h3>

            Notifications

        </h3>

    </div>

    <div class="notification-body">

        <div class="notification-item">

            🥚 Your Large Hen produced today's egg.

        </div>

        <div class="notification-item">

            💰 Your withdrawal has been processed.

        </div>

        <div class="notification-item">

            🎉 You completed an egg tray.

        </div>

    </div>

</div> -->

@endsection



@push('scripts')

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script src="{{ asset('js/dashboard.js') }}"></script>

<script>

document.querySelectorAll('.btn-buy').forEach(button=>{

    button.addEventListener('click',function(){

        this.innerHTML='Processing...';

    });

});

const copyButton=document.querySelector('.referral-link button');

if(copyButton){

    copyButton.addEventListener('click',()=>{

        const input=document.querySelector('.referral-link input');

        input.select();

        document.execCommand('copy');

        copyButton.innerHTML='Copied!';

        setTimeout(()=>{

            copyButton.innerHTML='Copy Link';

        },2000);

    });

}

</script>

@endpush
