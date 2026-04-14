@extends('layouts.app')

@section('content')
<div class="container" dir="rtl">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3>📋 قائمة المهام</h3>

        <a href="{{ route('tasks.create') }}" class="btn btn-primary">
            ➕ إضافة مهمة
        </a>
    </div>

    {{-- 🔍 البحث + الفلترة --}}
    <form method="GET" class="mb-4">
        <div class="row">

            <div class="col-md-6">
                <input type="text"
                       name="search"
                       class="form-control"
                       placeholder="ابحث عن مهمة..."
                       value="{{ request('search') }}">
            </div>

            <div class="col-md-3">
                <select name="status" class="form-control">
                    <option value="">كل الحالات</option>
                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>
                        غير مكتملة
                    </option>
                    <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>
                        مكتملة
                    </option>
                </select>
            </div>

            <div class="col-md-3">
                <button class="btn btn-primary w-100">
                    بحث 🔍
                </button>
            </div>

        </div>
    </form>

    {{-- الرسائل --}}
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    {{-- المهام --}}
    <div class="row">

        @forelse($tasks as $task)
            <div class="col-md-4 mb-3">

                <div class="card shadow-sm">

                    <div class="card-body">

                        <h5>{{ $task->title }}</h5>

                        <p class="text-muted">
                            {{ $task->description }}
                        </p>

                        @if($task->status == 'completed')
                            <span class="badge bg-success">مكتملة</span>
                        @else
                            <span class="badge bg-warning text-dark">غير مكتملة</span>
                        @endif

                        <hr>

                        <div class="d-flex justify-content-between">

                            <a href="{{ route('tasks.edit', $task->id) }}"
                               class="btn btn-sm btn-info text-white">
                                تعديل
                            </a>

                            <form action="{{ route('tasks.toggle', $task->id) }}" method="POST">
                                @csrf
                                @method('PATCH')

                                <button class="btn btn-sm btn-success">
                                    تبديل
                                </button>
                            </form>

                            <form action="{{ route('tasks.destroy', $task->id) }}" method="POST">
                                @csrf
                                @method('DELETE')

                                <button class="btn btn-sm btn-danger"
                                        onclick="return confirm('هل تريد الحذف؟')">
                                    حذف
                                </button>
                            </form>

                        </div>

                    </div>
                </div>

            </div>
        @empty
            <div class="col-12 text-center text-muted">
                لا توجد مهام
            </div>
        @endforelse

    </div>

    <div class="mt-3">
        {{ $tasks->links() }}
    </div>

</div>
@endsection