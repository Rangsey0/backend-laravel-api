@extends('admin.layout')

@section('content')
<style>
    body {
        background-color: #0d1117;
    }

    .dashboard-card {
        background: linear-gradient(145deg, #161b22, #0d1117);
        border: 1px solid #21262d;
        color: #e6edf3;
        border-radius: 16px;
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }

    .dashboard-card::before {
        content: "";
        position: absolute;
        top: -50%;
        left: -50%;
        width: 200%;
        height: 200%;
        background: radial-gradient(circle, rgba(88, 166, 255, 0.15), transparent 60%);
        opacity: 0;
        transition: opacity 0.3s ease;
    }

    .dashboard-card:hover::before {
        opacity: 1;
    }

    .dashboard-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 40px rgba(0, 0, 0, 0.8);
    }

    .dashboard-icon {
        font-size: 40px;
        color: #58a6ff;
        margin-bottom: 10px;
    }

    .dashboard-title {
        font-size: 14px;
        text-transform: uppercase;
        letter-spacing: 1px;
        color: #8b949e;
    }

    .dashboard-number {
        font-size: 36px;
        font-weight: bold;
        margin-top: 5px;
    }
</style>

<div class="row g-4">
    <div class="col-md-4">
        <div class="card dashboard-card">
            <div class="card-body text-center">
                <div class="dashboard-icon">📚</div>
                <div class="dashboard-title">Total Novels</div>
                <div class="dashboard-number">{{ $novelCount ?? 0 }}</div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card dashboard-card">
            <div class="card-body text-center">
                <div class="dashboard-icon">📖</div>
                <div class="dashboard-title">Total Chapters</div>
                <div class="dashboard-number">{{ $chapterCount ?? 0 }}</div>
            </div>
        </div>
    </div>
</div>
@endsection