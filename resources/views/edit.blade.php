<html>

<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

<body>
    @php
             $skills=explode(',',$data->skills);
    @endphp
    <div class="container mt-5">
        <div class="card p-4">
            <form action="{{ route('submit') }}" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="id" value="{{ $data->id }}">
                @csrf
                <div class="form-group mt-3">
                    <label for="exampleInputEmail1">User Name</label>
                    <input type="text" class="form-control" id="exampleInputEmail1" name="name" placeholder="Enter name" value="{{ $data->name }}">
                    

                </div>
              
                <div class="form-group mt-3">
                    <label for="exampleFormControlTextarea1">Enter your address</label>
                    <textarea class="form-control" id="exampleFormControlTextarea1" rows="3" name="address">{{ $data->name }}</textarea>
                    
                </div>
                 <div class="form-group mt-3">
                    <label>old Image</label>
                <img src=" {{ asset('images/'.$data->image)}}" width="100">
                 </div>
               
                <div class="form-group mt-3">

                    <label for="exampleFormControlFile1">Add Your Image</label>
                    <input type="file" class="form-control-file" id="exampleFormControlFile1" name="image">
                     
                </div>
                      <label>Choose your city</label>
                <div class="form-check mt-3">
                     
                    <input type="checkbox" name="skills[]" class="form-check-input" id="exampleCheck1" {{  in_array('php',$skills) ? 'checked':'' }} value="php">
                    <label class="form-check-label" for="exampleCheck1">Php</label>
                </div>
                <div class="form-check">
                    <input type="checkbox"  name="skills[]" class="form-check-input" id="exampleCheck1" {{ in_array('.net',$skills) ? 'checked':'' }} value=".net">
                    <label class="form-check-label" for="exampleCheck1">.net</label>
                </div>
                <div class="form-check">
                    <input type="checkbox" name="skills[]"  class="form-check-input" id="exampleCheck1" {{ in_array('reactjs',$skills) ? 'checked':'' }} value="reactjs">
                    <label class="form-check-label" for="exampleCheck1">Reactjs</label>
                </div>
                
                     <label>Select your city</label>
                <select class="form-control form-control-sm mt-3" name="city">
                    <option value="Ahmedabad" {{ $data->city=='Ahmedabad' ? 'selected' : ''}}">Ahmedabad</option>
                    <option value="surat" {{ $data->city=='surat' ? 'selected' : ''}}">Surat</option>
                    <option value="vadodara" {{ $data->city=='vadodara' ? 'selected' : ''}}">Vadodara</option>
                    <option value="gandhinagar" {{ $data->city=='gandhinagar' ? 'selected' : ''}}">Gandhinagar</option>
                    <option value="bhavnagar" {{ $data->city=='bhavnagar' ? 'selected' : ''}}">Bhavnagar</option>

                </select>
                 <label>Select your gender</label>
                <div class="form-check mt-3">
                    
                    <input class="form-check-input" type="radio"  name="gender" id="exampleRadios1" value="male" {{ $data->gender=='male' ? 'checked' :''}}>
                    <label class="form-check-label" for="exampleRadios1">
                        Male
                    </label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="radio"  name="gender" id="exampleRadios2" value="female" {{ $data->gender=='female' ? 'checked' :''}}>
                    <label class="form-check-label" for="exampleRadios2">
                        Female
                    </label>
                </div>
                  

                <button type="submit" class="btn btn-primary">Submit</button>
            </form>
        </div>
    </div>
</body>

</html>