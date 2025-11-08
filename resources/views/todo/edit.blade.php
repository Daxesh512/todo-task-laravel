<x-header>
    <x-slot:title>Edit task</x-slot:title>
</x-header>
<div class="container w-25 mt-5">
    <h4 class="text-center">Edit Task</h4>
    <form action="{{ route('todos.update', $todo->id) }}" method="post">
        @csrf
        @method('PUT')
        <input type="hidden" name="todo_id" value="{{ $todo->id }}">
        <div class="form-group">
            <label for="title">Title</label>
            <input type="text" class="form-control" id="title" name="title" required
                value="{{ $todo->title }}">
        </div>
        <div class="form-group">
            <label for="content">Content</label>
            <textarea name="content" cols="5" rows="5" class="form-control" required>{{ $todo->content }}</textarea>
        </div>

        <div class="form-group">
            <label for="status">Status</label>
            <select name="is_completed" class="form-control">
                <option value="1">Completed</option>
                <option value="0">In Completed</option>
            </select>
        </div>

        <button type="submit" class="btn btn-danger mt-3">Update</button>

        <a href="{{route('todos.index')}}" class="btn btn-dark">Cancel</a>
    </form>
</div>
<x-footer></x-footer>
