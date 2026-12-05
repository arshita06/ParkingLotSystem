<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Lists</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    {{-- <form action="{{ route('user.index')}}" method="GET"> --}}
        <div class="container mt-5">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-primary text-white d flex justify-content-between align-items-center">
                    <h4 class="mb-0">User List</h4>
                    <a href="{{ route('user.create') }}" class="btn btn-light btn-sm">
                        + Add New
                    </a>
                </div>
                <div class="card-body">

                    @if(session('success'))
                        <div class="alert alert-success">
                            {{ (session('success')) }}
                        </div>
                    @endif

                    <div class="table-responsive">
                        <table class="table table-bordered table-hover text-center">
                            <thead class="table-light">
                                <tr>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Role</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if($users->isEmpty())
                                    <p>No Records Found</p>
                                @else
                                    @foreach ($users as $user)
                                        <tr>
                                            <td>{{$user->name}}</td>
                                            <td>{{ $user->email}}</td>
                                            <td>{{ $user->role}}</td>
                                            <td>
                                                <div class="d-flex justify-content-center gap-2">
                                                    <a href="{{ route('user.edit', $user->id)}}"
                                                        class="btn btn-warning btn-sm">
                                                        Edit
                                                    </a>
                                                    <form action="{{ route('user.destroy', $user->id)}}" method="POST">
                                                        @csrf
                                                        @method('DELETE')

                                                        <button type="submit" class="btn btn-danger btn-sm">
                                                            Delete
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                @endif
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div> 
    {{-- </form> --}}
</body> 
</html>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <form action="{{ route('user.update', $user->id)}}" method="POST">
        @csrf
        @method('PUT')
        <div class="container mt-5">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-primary text-white d flex justify-content-between align-items-center">
                    <h4 class="mb-0">Edit Form</h4>
                    {{-- <a href="{{ route('user.index') }}" class="btn btn-light btn-sm">
                        + Add New
                    </a> --}}
                </div>
                <div class="card-body">

                    {{-- @if(session('success'))
                        <div class="alert alert-success">
                            {{ (session('success')) }}
                        </div>
                    @endif

                    <div class="table-responsive">
                        <table class="table table-bordered table-hover text-center">
                            <thead class="table-light">
                                <tr>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Role</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if($users->isEmpty())
                                    <p>No Records Found</p>
                                @else
                                    @foreach ($users as $user)
                                        <tr>
                                            <td>{{$user->name}}</td>
                                            <td>{{ $user->email}}</td>
                                            <td>{{ $user->role}}</td>
                                            <td>
                                                <a href="{{ route('user.index', $user->id)}}"
                                                    class="btn btn-warning btn-sm">
                                                    Edit
                                                </a>

                                                <button type="submit" class="btn btn-danger btn-sm">
                                                    Delete
                                                </button>
                                            </td>
                                        </tr>
                                    @endforeach
                                @endif
                            </tbody>
                        </table>
                    </div> --}}
                    <div style="margin-bottom: 15px;">
                        <label for="name">Name</label>
                        <input class="form-control" style="margin-top: 6px" type="text" id="name" name="name" value="{{ $user->name }}">
                    </div>
                    <div style="margin-bottom: 15px;">
                        <label for="email">Email</label>
                        <input class="form-control" style="margin-top: 6px" type="text" name="email" id="email" value="{{ $user->email }}">
                    </div>
                    <div style="margin-bottom: 15px;">
                        <label for="password">Password</label>
                        <input class="form-control" style="margin-top: 6px" type="text" name="password" id="password" placeholder="eg. 12xxxxx">
                    </div>
                    <div>
                        <label for="role">Role</label>
                        <select class="form-select" id="role" name="role" style="margin-top: 6px" required>
                            <option value="">Select Role</option>
                            <option value="admin" {{$user->role == 'admin'? 'selected' : ''}}>Admin</option>
                            <option value="user" {{ $user->role == 'user' ? 'selected': ''}}>User</option>
                        </select>
                    </div>

                    <div>
                        <button type="submit" style="margin-top: 15px;" class="btn btn-primary">
                            Submit
                        </button>
                    </div>


                </div>
            </div>
        </div> 
    </form>
</body> 
</html>
