<x-header>
    <x-slot:title>Create task</x-slot:title>
</x-header>
<div class="container w-25 mt-5">
    <h4 class="text-center">Create Task</h4>
<form action="{{route('todos.store')}}" method="post">
    @csrf
    <div class="form-group">
        <label for="title">Title</label>
        <input type="text" class="form-control" id="title" name="title" required>
    </div>
    <div class="form-group">
        <label for="content">Content</label>
        <textarea name="content" id="" cols="5" rows="5" class="form-control" required></textarea>
    </div>
    <button type="submit" class="btn btn-danger mt-3">create</button>
</form>
</div>
<x-footer></x-footer>
