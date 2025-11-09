<?php 
//require_once('session_login.php');
include('db_connect.php');
?>

<br />
<div class="container-fluid">
    <div class="col-md-1"></div>
    <div class="col-md-8">
        <div class="panel panel-success">
            <div class="panel panel-success">
                <div class="panel-heading">
                    <h3 class="panel-title">Case List</h3>
                </div>
                <div id="trans-table">
                    <table id="myTable-trans" class="table table-bordered table-hover" cellspacing="0" width="100%">
                        <thead>
                            <tr>
                                <th>S/N</th>
                                <th>Case Number</th>
                                <th><center>Crime Type</center></th>
                                <th><center>Time Reported</center></th>
                                <th><center>NCO</center></th>
                                <th><center>CID</center></th>
                                <th><center>Investigation Status</center></th>
                                <th><center>Action</center></th>
                            </tr>
                        </thead>
                    
                    </table>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-1"></div>
</div>

<?php include('scripts.php'); ?>

<script type="text/javascript">
    $(document).ready(function() {
        $('#myTable-trans').DataTable();
    });
</script>
</body>
</html>
