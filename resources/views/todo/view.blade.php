<x-header>
    <x-slot:title>View Task</x-slot:title>
</x-header>


<div class="card mx-auto mt-4 shadow-lg p-3 mb-5 bg-black rounded" style="width: 25%;">
    <div class="card-body">
        <p class="text-center text-white">Id: {{ $todo->id }}</p>
        <h4 class="card-title text-white">Title: {{ $todo->title }}</h4>
        <p class="card-text text-white">Content: {{ $todo->content }}</p>
        <a href="{{route('todos.index')}}" class="btn btn-primary">Cancel</a>
    </div>
</div>



<x-footer></x-footer>
