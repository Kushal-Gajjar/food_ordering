<?php 
include('top.php');
$msg="";
$name="";
$mobile="";
$id="";

if(isset($_GET['id']) && $_GET['id']>0){
	$id=get_safe_value($_GET['id']);
	$row=mysqli_fetch_assoc(mysqli_query($con,"select * from delivery_boy where id='$id'"));
	$name=$row['name'];
	$mobile=$row['mobile'];
}

if(isset($_POST['submit'])){
	$name=get_safe_value($_POST['name']);
    $password = $_POST['password'] ?? '';
	$mobile=get_safe_value($_POST['mobile']);
	$added_on=date('Y-m-d h:i:s');
	
	if($id==''){
		$sql="select * from delivery_boy where mobile='$mobile'";
	}else{
		$sql="select * from delivery_boy where mobile='$mobile' and id!='$id'";
	}	
	if (($id === '' || $password !== '') && (strlen($password) < 12 || strlen($password) > 72)) {
        $msg = 'Use a password of 12 to 72 bytes.';
    } elseif(mysqli_num_rows(mysqli_query($con,$sql))>0){
		$msg="Delivery boy already added";
	}else{
        $hash = $password === '' ? null : password_hash($password, PASSWORD_DEFAULT);
        $name = $_POST['name'];
        $mobile = $_POST['mobile'];
        if ($id === '') {
            $stmt = $con->prepare('INSERT INTO delivery_boy(name,password,mobile,status,added_on) VALUES (?,?,?,1,?)');
            $stmt->bind_param('ssss', $name, $hash, $mobile, $added_on);
        } else {
            $stmt = $con->prepare('UPDATE delivery_boy SET name=?, password=COALESCE(?,password), mobile=? WHERE id=?');
            $stmt->bind_param('sssi', $name, $hash, $mobile, $id);
        }
        $stmt->execute();
        redirect('delivery_boy.php');
	}
}
?>
<div class="row">
			<h1 class="grid_title ml10 ml15">Manage Delivery Boy</h1>
            <div class="col-12 grid-margin stretch-card">
              <div class="card">
                <div class="card-body">
                  <form class="forms-sample" method="post">
                    <div class="form-group">
                      <label for="exampleInputName1">Name</label>
                      <input type="text" class="form-control" placeholder="name" name="name" required value="<?php echo htmlspecialchars($name, ENT_QUOTES, "UTF-8"); ?>">
                    </div>
					<div class="form-group">
                      <label for="exampleInputName1">Mobile</label>
                      <input type="text" class="form-control" placeholder="mobile" name="mobile" required value="<?php echo htmlspecialchars($mobile, ENT_QUOTES, "UTF-8"); ?>">
					  <div class="error mt8"><?php echo $msg?></div>
                    </div>
                    <div class="form-group">
                      <label for="exampleInputEmail3" required>Password</label>
                      <input type="password" class="form-control" name="password" autocomplete="new-password" minlength="12" maxlength="72" <?php echo $id === "" ? "required" : ""; ?>>
                      <small>For an existing account, leave blank to keep the current password.</small>
                    </div>
                    
                    <button type="submit" class="btn btn-primary mr-2" name="submit">Submit</button>
                  </form>
                </div>
              </div>
            </div>
            
		 </div>
        
<?php include('footer.php');?>
