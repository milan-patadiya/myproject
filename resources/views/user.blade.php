<html>
    <head>
       <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
       <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <body>

<button class="btn btn-primary mt-5 mb-5">
  <a href="{{  route('add') }}" style="color:white;text-decoration:none;">Add New User</a>
</button>

@if(!session()->has('user_id'))
<button class="btn btn-primary mt-5 mb-5"><a href="{{ route('login') }}" style="color:white;text-decoration:none;" >Login</a></button>
@endif
@if(session()->has('user_id'))
<button class="btn btn-primary mt-5 mb-5"><a href="{{ route('logout') }}" style="color:white;text-decoration:none;" >Logout</a></button>
@endif

<table class="table">
  <thead>
    <tr>
      <th scope="col">id</th>
      <th scope="col">name</th>
      <th scope="col">address</th>
      <th scope="col">city</th>
       <th scope="col">image</th>
        <th scope="col">gender</th>
         <th scope="col">skills</th>
           <th scope="col">Edit</th>
             <th scope="col">Delete</th>
    </tr>
  </thead>
  <tbody>
    @foreach($data as $d)
    <tr>
      <th scope="row">{{ $d->id }}</th>
      <td>{{ $d->name }}</td>
      <td>{{ $d->address }}</td>
      <td>{{ $d->city }}</td>
      <td><img src=" {{  asset('images/'.$d->image) }}" width="50px"></td>
      <td>{{ $d->gender }}</td>

      <td>{{ $d->skills }}</td>
      <td><a href="{{ route('edit',$d->id) }}"><i class="bi bi-pencil-square"></i></a></td>
      <td><a href="{{ route('delete',$d->id) }}"><i class="bi bi-trash"></i></a></td>

    </tr>
    @endforeach
    
    
  </tbody>
</table>
    </body>
</html>