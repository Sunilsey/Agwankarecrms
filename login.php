<?php
session_start();
include 'db_connect.php';

if (isset($_POST['login'])) {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = md5($_POST['password']); // 🔒 Hash entered password using MD5

    $qry = $conn->query("SELECT * FROM complainants WHERE email = '$email' AND password = '$password'");

    if ($qry && $qry->num_rows > 0) {
        $row = $qry->fetch_assoc();
        $_SESSION['login_id'] = $row['id'];
        $_SESSION['login_name'] = $row['name'];
        $_SESSION['login_email'] = $row['email'];

        header("Location: home.php");
        exit;
    } else {
        $error = "⚠️ Email or password is incorrect.";
    }
}
?>
<div class="container-fluid">
	<form action="" id="login-frm">
		<div class="form-group">
			<label for="" class="control-label">Email</label>
			<input type="email" name="email" required="" class="form-control">
		</div>
		<div class="form-group">
			<label for="" class="control-label">Password</label>
			<input type="password" name="password" required="" class="form-control">
			<br>
			<small><a href="javascript:void(0)" id="new_account">Create New Account</a></small>
			<br>
			<p><a href="forgot_password.php" style="font-size:13px;">Forgot Password?</a></p>
		</div>
		<button class="button btn btn-primary btn-sm">Login</button>
		<button class="button btn btn-secondary btn-sm" type="button" data-dismiss="modal">Cancel</button>
	</form>
</div>

<style>
	#uni_modal .modal-footer{
		display:none;
	}
</style>

<script>
	$('#new_account').click(function(){
		uni_modal("Create an Account",'signup.php?redirect=index.php?page=checkout')
	})
	$('#login-frm').submit(function(e){
		e.preventDefault()
		start_load()
		if($(this).find('.alert-danger').length > 0 )
			$(this).find('.alert-danger').remove();
		$.ajax({
			url:'admin/ajax.php?action=login2',
			method:'POST',
			data:$(this).serialize(),
			error:err=>{
				console.log(err)
		end_load()

			},
			success:function(resp){
				if(resp == 1){
					location.href ='<?php echo isset($_GET['redirect']) ? $_GET['redirect'] : 'index.php?page=home' ?>';
				}else{
					$('#login-frm').prepend('<div class="alert alert-danger">Email or password is incorrect.</div>')
		end_load()
				}
			}
		})
	})
</script>