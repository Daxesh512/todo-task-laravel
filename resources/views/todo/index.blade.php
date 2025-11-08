<x-header>
    <x-slot:title>Todo app</x-slot:title>
</x-header>


<section class="vh-100 gradient-custom-2">
    <div class="container py-5 h-59">
        <div class="row d-flex justify-content-center align-items-center h-100">
            <div class="col-md-12 col-xl-10">

                <div class="card mask-custom">
                    <div class="card-body p-4 text-black">
                        <h1 class="text-center">Todo Task</h1>
                        <x-alert></x-alert>

                        <a href="{{ route('todos.create') }}" class="btn btn-warning">Add</a>

                        <table class="table text-white mb-0">
                            @if (count($todos) > 0)
                                <thead>
                                    <tr>
                                        <th scope="col">#</th>
                                        <th scope="col">Title</th>
                                        <th scope="col">content</th>
                                        <th scope="col">completed</th>
                                        <th scope="col">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($todos as $todo)
                                        <tr class="fw-normal">
                                            <th class="border-0">
                                                <span class="ms-2"> {{ $todo->id }} </span>
                                            </th>
                                            <td class="border-0 align-middle">{{ $todo->title }}</td>
                                            <td class="border-0 align-middle">
                                                <h6 class="mb-0">{{ $todo->content }}
                                                </h6>
                                            </td>

                                            <td class="border-0 align-middle">
                                                <h6 class="mb-0">
                                                    @if ($todo->is_completed == 1)
                                                        <h6 class="badge bg-success"> completed </h6>
                                                    @else
                                                        <h6 class="badge bg-danger">In completed</h6>
                                                    @endif
                                                </h6>
                                            </td>
                                            <td class="border-0 align-middle">
                                                <a href="{{ route('todos.edit', $todo->id) }}" class="btn btn-success"
                                                    onclick="return confirm('Do you want to view?')">Edit</a>
                                                <a href="{{ route('todos.show', $todo->id) }}" class="btn btn-warning"
                                                    onclick="return confirm('Do you want to view?')">View</a>


                                                <form action="{{ route('todos.destroy', $todo->id) }}" method="post">
                                                    @csrf
                                                    @method('DELETE')
                                                    <input type="hidden" name="todo_id">
                                                    <button class="btn btn-danger" type="submit"
                                                        onclick="return confirm('Do you want to view?')">Delete</butt>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>

                        </table>
                    @else
                        <h4>No Todos created yet</h4>
                        @endif
                        <div class="d-flex align-items-center justify-content-center">
                            {{ $todos->links() }}
                        </div>
                    </div>

                </div>

            </div>
        </div>
    </div>
</section>

<x-footer></x-footer>
