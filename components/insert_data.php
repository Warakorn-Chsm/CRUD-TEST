<h2 class="mt-4">Add Student</h2>


<div class="mb-3">
  <label for="exampleFormControlInput1" class="form-label">Name-LastName</label>
  <input type="text" class="form-control" id="uname" placeholder="Name-LastName">
</div>

<div class="mb-3">
  <label for="exampleFormControlInput1" class="form-label">Phone Number</label>
  <input type="tel" class="form-control" id="tel" placeholder="Phone Number">
</div>

<div class="mb-3">
  <label for="exampleFormControlInput1" class="form-label">Email</label>
  <input type="email" class="form-control" id="email" placeholder="name@example.com">
</div>

<button type="button" class="btn btn-success insert_data">Add Data</button>

<script>
  $(document).on('click','.insert_data', function(){
    var uname = document.getElementById('uname').value;
    var tel = document.getElementById('tel').value;
    var email = document.getElementById('email').value;
    if(uname == ""){
      document.getElementById("uname").focus();
    } else if(tel == ""){
      document.getElementById("tel").focus();
    } else if(email == ""){
      document.getElementById("email").focus();
    } 
    
    else {
      $.ajax({
                url: "api/api.php",
                method: "POST",
                data: {program:"insert_data",uname:uname, tel:tel, email:email},
                success:function(msg){
                  if (msg == 'insert_success'){
                    Swal.fire(
                      'Add Data Successfully!',
                      '',
                      'success'
                    ).then(function() {window.location.href="?pt=list_data";})
                  } else {
                    Swal.fire(
                      'Error',
                      'Please Try Again',
                      'error'
                    )
                  }
                }
              });
    }
    
  });
  

</script>