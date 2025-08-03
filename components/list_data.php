<?php
$sql = "SELECT
    `student_endcodeid`,
    `student_name`,
    `student_tel`,
    `student_email`
FROM
    `student`";
    $query_sql = $conn->query($sql);

?>

<div class="alert alert-primary" role="alert">
  Hello <?php echo $_SESSION['user_name']; ?>
</div>
<h2 class="mt-4">Student List</h2>

<table class="table">
  <thead>
    <tr>
      <th scope="col">No.</th>
      <th scope="col">Name-Lastname</th>
      <th scope="col">Phone Number</th>
      <th scope="col">Email</th>
      <th scope="col">Actions</th>
    </tr>
  </thead>
  <tbody>

  <?php
    $count = 0;
    while($res = mysqli_fetch_array($query_sql)){ ?>

    <tr>
      <th scope="row"><?php echo $count=$count+1; ?></th>
      <td><?php echo $res['student_name']?></td>
      <td><?php echo $res['student_tel']?></td>
      <td><?php echo $res['student_email']?></td>
      <td>
        <button type="button" class="btn btn-warning edit_data" id="<?php echo $res['student_endcodeid']; ?>">Edit</button>
        <button type="button" class="btn btn-danger delete_data" id="<?php echo $res['student_endcodeid']; ?>">Delete</button>
      </td>
    </tr>
    <?php } ?>

      <!-- modal edit -->
      <div class="modal fade" id="modal_edit_data">
        <div class="modal-dialog">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title" id="exampleModalLabel">Edit Data</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <!-- modal body -->
            <div class="modal-body">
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
            </div>

            <input type="hidden" id="id_data" value="">

            <!-- modal footer -->
            <div class="modal-footer">
              <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
              <button type="button" class="btn btn-primary save_edit_data">Save changes</button>
            </div>
          </div>
        </div>
      </div>

    <script>
        // save edit data
        $(document).on('click','.save_edit_data',function(){
          id_data = save_edit_data = document.getElementById("id_data").value;
          uname = save_edit_data = document.getElementById("uname").value;
          tel = save_edit_data = document.getElementById("tel").value;
          email = save_edit_data = document.getElementById("email").value;
           $.ajax({
                url: "api/api.php",
                method: "POST",
                data: {id_data:id,program:"save_edit_data", uname:uname, tel:tel, email:email},
                success:function(msg){
                  if (msg == 'save_edit_success'){
                    Swal.fire(
                      'Edited Successfully!',
                      '',
                      'success'
                    ).then(function() {window.location.reload();})
                  } else {
                    Swal.fire(
                      'Error',
                      'Please Try Again',
                      'error'
                    )
                  }
                }
              });

        });


        // edit data
        $(document).on('click','.edit_data',function(){
          id = $(this).attr("id");
          $.ajax({
            url: "api/api.php",
            method: "POST",
            dataType: 'json', // send to be json
            data: {endcodeid:id,program:"edit_data"},
            success:function(msg){
              student_name = msg[0]['student_name'];
              student_tel = msg[0]['student_tel'];
              student_email = msg[0]['student_email'];
              student_endcodeid = msg[0]['student_endcodeid'];

              document.getElementById("uname").value = student_name;
              document.getElementById("tel").value = student_tel;
              document.getElementById("email").value = student_email;
              document.getElementById("id_data").value = id;

              $("#modal_edit_data").modal('show');
            }
          })

        });



        // delete data
        $(document).on('click','.delete_data',function(){
          id = $(this).attr("id");
          Swal.fire({
            title: "Are you sure?",
            text: "You won't be able to revert this!",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#3085d6",
            cancelButtonColor: "#d33",
            confirmButtonText: "Yes, delete it!"
          }).then((result) => {
            if (result.value) {
              $.ajax({
                url: "api/api.php",
                method: "POST",
                data: {id:id,program:"delete_data"},
                success:function(msg){
                  if (msg == 'delete_success'){
                    Swal.fire(
                      'Deleted Successfully!',
                      '',
                      'success'
                    ).then(function() {window.location.reload();})
                  } else {
                    Swal.fire(
                      'Error',
                      'Please Try Again',
                      'error'
                    )
                  }
                }
              });
            } else if (result.dismiss === Swal.DismissReason.cancel) {
              Swal.fire(
                'Cancel Deleted',
                '',
                'error'
              )
            }

          });
          return false;
          
          
        });
    </script>

  </tbody>
</table>
