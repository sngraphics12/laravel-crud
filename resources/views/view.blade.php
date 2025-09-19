<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap demo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  </head>
  <body>
    <h1 class="text-center mt-5">Display Data</h1>

<<<<<<< HEAD
    
        <div class="container">
            <div class="row">
                <div class="col-8 mx-auto mt-2">
                      <a href="form" class="btn btn-info mb-3">Add User</a>
=======
        <div class="container">
            <div class="row">
                <div class="col-8 mx-auto mt-5">
>>>>>>> ae1127a9e6599e60f5873302b45061660f977fc1
                    <table class="table table-bordered table-striped table-hover">
                        <tr>
                            <th>id</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Password</th>
                            <th class="text-center" colspan="2">Action</th>

                        </tr>

                        @foreach($students as $value)

                        <tr>
                            <td>{{$value ->id}}</td>
                            <td>{{$value ->name}}</td>
                            <td>{{$value ->email}}</td>
                            <td>{{$value ->password}}</td>
<<<<<<< HEAD
                            <td><a href="{{url('edit-data', $value ->id)}}" class="btn btn-success">Edit</a></td>
                            <td><a href="{{url('delete-data', $value ->id)}}" class="btn btn-danger">Delete</a></td>
                        </tr>

                        @endforeach
=======
                            <td><a href="" class="btn btn-success">Edit</a></td>
                            <td><a href="" class="btn btn-danger">Delete</a></td>
                        </tr>

                        @endforeach 
>>>>>>> ae1127a9e6599e60f5873302b45061660f977fc1


                    </table>
                </div>
            </div>
        </div>



    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
  </body>
</html>