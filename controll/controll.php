<?php
    include('../model/contact.php');
$get_data=new data_contact();
?>

<?php
    if(isset($_POST['txtsub']))
    {
        
        $insert=$get_data->insert_dangkyuser($_POST['txtgd'],$_POST['txtname'],$_POST['txtmonday']);   
        if($insert) echo "<script>alert('Nhap thanh cong');
        window.location.href='../VIEW/select.php';</script>";
        else echo "<script>alert('Không thực thi được')</script>";
    }
?>
<?php
    if(isset($_GET['xoa']))
    {
        $delete=$get_data->delete_gd_id($_GET['xoa']);
        if($delete) echo "<script>alert('Xoa thanh cong');
        window.location.href='../VIEW/select.php';</script>"; 
        else echo "<script>alert('Không thực thi được')</script>";
    }
?>
<?php
    if(isset($_POST['txtsub_update']))
    {
        $update = $get_data->update_gd_id($_POST['txtgd'], $_POST['txtname'], $_POST['txtmonday'], $_GET['sua']);
        if($update) echo "<script>alert('Cap nhat thanh cong');
        window.location.href='../VIEW/select.php';</script>";
        else echo "<script>alert('Không thực thi được')</script>";
    }
?>