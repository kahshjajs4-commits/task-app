@extends('layouts.app')

@section('content')
<div class="container">

    <h2 class="mb-4">📊 Dashboard</h2>

    <div class="row">

        <div class="col-md-3">
            <div class="card text-white bg-primary mb-3">
                <div class="card-body">
                    <h5>كل المهام</h5>
                    <h3>{{ $total ?? 0 }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card text-white bg-success mb-3">
                <div class="card-body">
                    <h5>مكتملة</h5>
                    <h3>{{ $completed ?? 0 }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card text-white bg-warning mb-3">
                <div class="card-body">
                    <h5>قيد العمل</h5>
                    <h3>{{ $pending ?? 0 }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card text-white bg-dark mb-3">
                <div class="card-body">
                    <h5>نسبة الإنجاز</h5>
                    <h3>{{ number_format($progress ?? 0, 1) }}%</h3>
                </div>
            </div>
        </div>

    </div>

    <!-- Progress Bar -->
    <div class="card mt-3">
        <div class="card-body">
            <h5>التقدم</h5>

            <div class="progress">
                <div class="progress-bar bg-success"
                     role="progressbar"
                     style="width: {{ $progress ?? 0 }}%">
                    {{ number_format($progress ?? 0, 1) }}%
                </div>
            </div>

        </div>
    </div>

</div>
@endsection