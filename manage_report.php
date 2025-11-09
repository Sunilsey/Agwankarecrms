<?php
include 'admin/db_connect.php';
session_start();
?>


<div class="container-fluid">



	<form action="" id="complaint-frm" method="post" enctype="multipart/form-data">
		<input type="hidden" name="id" value="">
		<div class="form-group">
			<label for="" class="control-label">Report Message (if you are a student, please include your matric no.)</label>
			<textarea cols="30" rows="3" name="message" required="" class="form-control"></textarea>
		</div>
		<div class="form-group">
			<label for="" class="control-label">Incident Address</label>
			<textarea cols="30" rows="2" name="address" required="" class="form-control"></textarea>
		<div class="form-group">
			<br>
  			<label for="phone" class="control-label">Phone Number</label>
  			<input 
  				 type="tel" 
   				 id="phone" 
   				 name="phone" 
     	 	 	 class="form-control" 
    			 required 
    			 placeholder="Enter phone number" 
    			 oninput="this.value = this.value.replace(/[^0-9]/g, '');" />
		</div>	
    	<div class="form-group">
     	  <label for="evidence" class="control-label">Upload Evidence</label><br>
    	  <input type="file" id="evidence" name="evidence" accept="image/*">
		</div>
	<div class="form-group">
		<button type="submit" class="button btn btn-primary btn-sm">Create</button>
		<button class="button btn btn-secondary btn-sm" type="button" data-dismiss="modal">Cancel</button>
	</div>
	</form>
</div>

<style>
	#uni_modal .modal-footer{
		display:none;
	}
	
</style>
<script>
	$('#complaint-frm').submit(function(e){
  e.preventDefault();
  start_load();

  let formData = new FormData(this);
  $.ajax({
    url: 'admin/ajax.php?action=complaint',
    method: 'POST',
    data: formData,
    contentType: false,
    processData: false,
    success: function(resp){
      if(resp == 1){
        alert_toast("Data successfully saved.", 'success');
        setTimeout(function(){ location.reload(); }, 1000);
      } else {
        alert("Upload failed — check server permissions or PHP upload code.");
      }
      end_load();
    }
  });
});
</script>
