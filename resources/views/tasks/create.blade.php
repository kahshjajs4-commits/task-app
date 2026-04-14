@extends('layouts.app')

@section('title', 'Create Task')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">

        <div class="card shadow-sm">

            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">إضافة مهمة جديدة</h5>
            </div>

            <div class="card-body">

                <form action="{{ route('tasks.store') }}" method="POST">
                    @csrf

                    {{-- العنوان --}}
                    <div class="mb-3">
                        <label>العنوان *</label>
                        <input type="text" name="title" class="form-control" required>
                    </div>

                    {{-- الوصف --}}
                    <div class="mb-3">
                        <label>الوصف</label>
                        <textarea name="description" class="form-control"></textarea>
                    </div>

                    <div class="row">

                        {{-- التاريخ --}}
                        <div class="col-md-4 mb-3">
                            <label>تاريخ التسليم</label>
                            <input type="date" name="due_date" class="form-control">
                        </div>

                        {{-- الحالة --}}
                        <div class="col-md-4 mb-3">
                            <label>الحالة</label>
                            <select name="status" class="form-control">
                                <option value="pending">غير مكتملة</option>
                                <option value="completed">مكتملة</option>
                            </select>
                        </div>

                        {{-- 🔥 الأولوية --}}
                        <div class="col-md-4 mb-3">
                            <label>الأولوية</label>
                            <select name="priority" class="form-control">
                                <option value="low">منخفض</option>
                                <option value="normal">عادي</option>
                                <option value="high">عاجل</option>
                            </select>
                        </div>

                    </div>

                    <button class="btn btn-primary">إضافة المهمة</button>
                    <a href="{{ route('tasks.index') }}" class="btn btn-secondary">رجوع</a>

                </form>

            </div>
        </div>

    </div>
</div>
@endsection