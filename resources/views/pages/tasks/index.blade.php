<div class="container">
    <h1>タスク一覧</h1>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <a href="#" class="btn btn-primary mb-3">新規タスク作成</a>

    <table class="table">
        <thead>
            <tr>
                <th>ID</th>
                <th>名前</th>
                <th>詳細</th>
                <th>点数</th>
                <th>終了日</th>
                <th>アクション</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($tasks as $task)
                <tr>
                    <td>{{ $task->id }}</td>
                    <td>{{ $task->name }}</td>
                    <td>{{ Str::limit($task->detail, 50) }}</td>
                    <td>{{ $task->point ?? 'N/A' }}</td>
                    <td>
                        @if($task->end_at)
                            {{ $task->end_at instanceof \Carbon\Carbon ? $task->end_at->format('Y-m-d') : $task->end_at }}
                        @endif
                    </td>
                    <td>
                        <a href="#" class="btn btn-sm btn-info">詳細</a>
                        <a href="#" class="btn btn-sm btn-warning">編集</a>
                        <form action="#" method="POST" style="display: inline-block;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('本当に削除しますか？')">削除</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
