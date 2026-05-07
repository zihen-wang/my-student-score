@extends('layouts.app')

@section('title', '学生列表')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">学生列表</h5>
        <a href="{{ route('students.create') }}" class="btn btn-primary">
            <i>➕</i> 添加学生
        </a>
    </div>
    <div class="card-body">
        <form method="GET" action="{{ route('students.index') }}" class="mb-3">
            <div class="row g-2">
                <div class="col-md-4">
                    <input type="text" name="search" class="form-control" placeholder="搜索姓名或学号..." value="{{ request('search') }}">
                </div>
                <div class="col-auto">
                    <button type="submit" class="btn btn-outline-primary">搜索</button>
                    <a href="{{ route('students.index') }}" class="btn btn-outline-secondary">重置</a>
                </div>
            </div>
        </form>

        @if($students->count() > 0)
        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead>
                    <tr>
                        <th width="60">ID</th>
                        <th>姓名</th>
                        <th>学号</th>
                        <th>成绩</th>
                        <th>创建时间</th>
                        <th width="150">操作</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($students as $student)
                    <tr>
                        <td>{{ $student->id }}</td>
                        <td>{{ $student->name }}</td>
                        <td><code>{{ $student->student_id }}</code></td>
                        <td>
                            @if($student->score >= 90)
                                <span class="badge bg-success">{{ $student->score }}</span>
                            @elseif($student->score >= 60)
                                <span class="badge bg-primary">{{ $student->score }}</span>
                            @else
                                <span class="badge bg-danger">{{ $student->score }}</span>
                            @endif
                        </td>
                        <td>{{ $student->created_at->format('Y-m-d H:i') }}</td>
                        <td>
                            <a href="{{ route('students.edit', $student->id) }}" class="btn btn-sm btn-outline-primary btn-action">编辑</a>
                            <form method="POST" action="{{ route('students.destroy', $student->id) }}" style="display:inline;" onsubmit="return confirm('确定要删除该学生吗？');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger btn-action">删除</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="d-flex justify-content-center">
            {{ $students->appends(request()->query())->links() }}
        </div>
        @else
        <div class="text-center text-muted py-5">
            <p>暂无学生数据</p>
            <a href="{{ route('students.create') }}" class="btn btn-primary">添加第一个学生</a>
        </div>
        @endif
    </div>
</div>
@endsection
