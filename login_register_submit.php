<?php
session_start();
include('database.inc.php');
include('function.inc.php');
include('constant.inc.php');
include('smtp/PHPMailerAutoload.php');

$type=get_safe_value($_POST['type']);
$added_on=date('Y-m-d h:i:s');
if (($type === 'register' || $type === 'forgot') && !mail_configured()) {
    echo json_encode(['status'=>'error', 'msg'=>'Email is not configured. Contact the local administrator.', 'field'=>'form_msg']);
    exit;
}
if($type=='register'){
	$name=get_safe_value($_POST['name']);
	$email=get_safe_value($_POST['email']);
	$mobile=get_safe_value($_POST['mobile']);
	$password=$_POST['password'];

	$check=mysqli_num_rows(mysqli_query($con,"select * from user where email='$email'"));
	if($check>0){
		$arr=array('status'=>'error','msg'=>'Email id already registered','field'=>'email_error');
	}else{
		$new_password=password_hash($password,PASSWORD_BCRYPT);
		$rand_str=bin2hex(random_bytes(10));
		$referral_code=rand_str();
		if(isset($_SESSION['FROM_REFERRAL_CODE']) && $_SESSION['FROM_REFERRAL_CODE']!=''){
			$from_referral_code=$_SESSION['FROM_REFERRAL_CODE'];
		}else{
			$from_referral_code='';
		}
		mysqli_query($con,"insert into user(name,email,mobile,password,status,email_verify,added_on,rand_str,referral_code,from_referral_code) values('$name','$email','$mobile','$new_password','1','0','$added_on','$rand_str','$referral_code','$from_referral_code')");
		$id=mysqli_insert_id($con);
		unset($_SESSION['FROM_REFERRAL_CODE']);

		$getSetting=getSetting();
		$wallet_amt=$getSetting['wallet_amt'];
		if($wallet_amt>0){
				manageWallet($id,$wallet_amt,'in','Register');
		}
		$html=FRONT_SITE_PATH."verify/".$rand_str;
		$sent = send_email($email,$html,'Verify your email id');
        $arr = ['status'=>$sent ? 'success' : 'error', 'msg'=>$sent ? 'Check your email to verify your account.' : 'Verification email failed. Contact the administrator.', 'field'=>'form_msg'];
	}
	echo json_encode($arr);
}

if($type=='login'){
	$email=get_safe_value($_POST['user_email']);
	$password=$_POST['user_password'];

	$res=mysqli_query($con,"select * from user where email='$email'");
	$check=mysqli_num_rows($res);
	if($check>0){
		$row=mysqli_fetch_assoc($res);
		$status=$row['status'];
		$email_verify=$row['email_verify'];
		$dbpassword=$row['password'];
		if($email_verify==1){
			if($status==1){
				if(password_verify($password,$dbpassword)){
                    session_regenerate_id(true);
					$_SESSION['FOOD_USER_ID']=$row['id'];
					$_SESSION['FOOD_USER_NAME']=$row['name'];
					$_SESSION['FOOD_USER_EMAIL']=$row['email'];
					$arr=array('status'=>'success','msg'=>'');

					if(isset($_SESSION['cart']) && count($_SESSION['cart'])>0){
						foreach($_SESSION['cart'] as $key=>$val){
							manageUserCart($_SESSION['FOOD_USER_ID'],$val['qty'],$key);
						}
					}

				}else{
					$arr=array('status'=>'error','msg'=>'Please enter correct password');
				}
			}else{
				$arr=array('status'=>'error','msg'=>'Your account has been deactivated.');
			}
		}else{
			$arr=array('status'=>'error','msg'=>'Please varify your email id');
		}
	}else{
		$arr=array('status'=>'error','msg'=>'Please enter valid email id');
	}
	echo json_encode($arr);
}

if ($type === 'forgot') {
    $stmt = $con->prepare('SELECT id, email FROM user WHERE email=? AND status=1 AND email_verify=1 LIMIT 1');
    $stmt->bind_param('s', $_POST['user_email']);
    $stmt->execute();
    $account = $stmt->get_result()->fetch_assoc();
    if ($account) {
        $token = bin2hex(random_bytes(32));
        $digest = hash('sha256', $token);
        $save = $con->prepare('UPDATE user SET reset_digest=?, reset_until=DATE_ADD(UTC_TIMESTAMP(), INTERVAL 15 MINUTE) WHERE id=?');
        $save->bind_param('si', $digest, $account['id']);
        $save->execute();
        $url = htmlspecialchars(FRONT_SITE_PATH . 'reset_password.php?token=' . $token, ENT_QUOTES, 'UTF-8');
        send_email($account['email'], '<a href="'.$url.'">Reset password</a>. This link expires in 15 minutes.', 'Password reset');
    }
    echo json_encode(['status'=>'success', 'msg'=>'If your account is eligible, check your email for a reset link.']);
}
