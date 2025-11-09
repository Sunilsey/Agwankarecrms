<?php
include 'db_connect.php'; // Ensure you have a valid database connection

if(isset($_GET['suspect_id'])){
    $qry = $conn->query("SELECT * FROM suspect where id= ".$_GET['suspect_id']);
    foreach($qry->fetch_array() as $k => $val){
        $$k=$val;
    }
    }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $address = $_POST['address'];
    $description = $_POST['description'];
    $crime = $_POST['crime'];
    // Other fields (date_created, description, crime_type) can be retrieved similarly

    // Validate input (e.g., check if required fields are not empty)

    // Insert data into the database
    $sql = "INSERT INTO suspect (name, address, description, crime ) VALUES ('$name', '$address', '$description', '$crime')";
    if ($conn->query($sql) === TRUE) {
        echo 1; // Success
    } else {
        echo 2; // Error (e.g., duplicate entry)
    }
}
?>


<div class="container-fluid">
    <form action="save_suspect.php" id="manage-suspect" method="POST">
        <input type="hidden" name="id" value="<?php echo isset($id) ? $id : ''; ?>">
        <div id="msg" class="form-group"></div>
        <div class="form-group">
            <label for="name" class="control-label">Name</label>
            <input type="text" class="form-control" name="name" value="<?php echo isset($name) ? $name : ''; ?>" required>
        </div>
        <div class="form-group">
            <label for="address" class="control-label">Address</label>
            <textarea name="address" id="address" cols="30" rows="4" class="form-control" required><?php echo isset($address) ? $address : ''; ?></textarea>
        </div>
        <div class="form-group">
            <label for="description" class="control-label">Description</label>
            <textarea name="description" id="description" cols="30" rows="4" class="form-control" required><?php echo isset($description) ? $description : ''; ?></textarea>
        </div>
        <div class="form-group">
            <label for="crime" class="control-label">Crime Type</label>
            <input type="text" class="form-control" name="crime" value="<?php echo isset($crime) ? $crime : ''; ?>" required>
        </div>
        <!-- <button type="submit" class="btn btn-primary">Save</button> -->
    </form>
</div>

<script>
$('.edit_suspect').click(function() {
    var suspectId = $(this).data('id');
    // Now you can use 'suspectId' in your logic for editing the suspect record
    // ...
});


    $('#manage-station').on('reset',function(){
        $('#msg').html('')
        $('input:hidden').val('')
    })
    $('#manage-station').submit(function(e){
        e.preventDefault()
        start_load()
        $('#msg').html('')
        $.ajax({
            url:'ajax.php?action=save_station',
            data: new FormData($(this)[0]),
            cache: false,
            contentType: false,
            processData: false,
            method: 'POST',
            type: 'POST',
            success:function(resp){
                if(resp==1){
                    alert_toast("Data successfully saved.",'success')
                        setTimeout(function(){
                            location.reload()
                        },1000)
                }else if(resp == 2){
                $('#msg').html('<div class="alert alert-danger mx-2">Station Name already exist.</div>')
                end_load()
                }   
            }
        })
    })

    $('.select2').select2({
        placeholder:"Please Select here",
        width:'100%'
    })
</script>