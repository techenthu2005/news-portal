<?php 
session_start();
include('includes/config.php');

// DEBUG – TURN ON ERRORS (must stay during development)
error_reporting(E_ALL);
ini_set('display_errors', 1);

if(strlen($_SESSION['login'])==0)
{ 
    header('location:index.php');
}
else{

// For adding post  
if(isset($_POST['submit']))
{
    // escape text input
    $posttitle   = mysqli_real_escape_string($con,$_POST['posttitle']);
    $catid       = intval($_POST['category']);
    $subcatid    = intval($_POST['subcategory']);
    $postdetails = mysqli_real_escape_string($con,$_POST['postdescription']);
    $postedby    = mysqli_real_escape_string($con,$_SESSION['login']);

    // build url
    $arr = explode(" ",$posttitle);
    $url = mysqli_real_escape_string($con, implode("-",$arr));

    // image
    $imgfile = $_FILES["postimage"]["name"];
    $extension = strtolower(pathinfo($imgfile, PATHINFO_EXTENSION));
    $allowed_extensions = array("jpg","jpeg","png","gif");

    if(!in_array($extension,$allowed_extensions))
    {
        echo "<script>alert('Invalid format. Only jpg / jpeg/ png /gif allowed');</script>";
    }
    else
    {
        $imgnewfile = md5($imgfile).".".$extension;
        move_uploaded_file($_FILES["postimage"]["tmp_name"],"postimages/".$imgnewfile);

        $status = 1; // active

        // include updationDate = NULL FIXED
        $query=mysqli_query($con,"
            INSERT INTO tblposts
            (PostTitle,CategoryId,SubCategoryId,PostDetails,PostUrl,Is_Active,PostImage,postedBy,updationDate)
            VALUES('$posttitle','$catid','$subcatid','$postdetails','$url','$status','$imgnewfile','$postedby',NULL)
        ");

        if($query){
            $msg="Post successfully added ";
        }
        else{
            $error="Something went wrong. MySQL: ".mysqli_error($con);
        } 
    }
}
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Newsportal | Add Post</title>

        <link href="../plugins/summernote/summernote.css" rel="stylesheet" />
        <link href="../plugins/select2/css/select2.min.css" rel="stylesheet" type="text/css" />
        <link href="../plugins/jquery.filer/css/jquery.filer.css" rel="stylesheet" />
        <link href="../plugins/jquery.filer/css/themes/jquery.filer-dragdropbox-theme.css" rel="stylesheet" />

        <link href="assets/css/bootstrap.min.css" rel="stylesheet" type="text/css" />
        <link href="assets/css/core.css" rel="stylesheet" type="text/css" />
        <link href="assets/css/components.css" rel="stylesheet" type="text/css" />
        <link href="assets/css/icons.css" rel="stylesheet" type="text/css" />
        <link href="assets/css/menu.css" rel="stylesheet" type="text/css" />
        <link href="assets/css/responsive.css" rel="stylesheet" type="text/css" />

        <script src="assets/js/modernizr.min.js"></script>

        <script>
        function getSubCat(val) {
          $.ajax({
          type: "POST",
          url: "get_subcategory.php",
          data:'catid='+val,
          success: function(data){
            $("#subcategory").html(data);
          }
          });
        }
        </script>
    </head>

    <body class="fixed-left">

        <div id="wrapper">

           <?php include('includes/topheader.php');?>
           <?php include('includes/leftsidebar.php');?>

            <div class="content-page">
                <div class="content">
                    <div class="container">


                        <div class="row">
                            <div class="col-xs-12">
                                <div class="page-title-box">
                                    <h4 class="page-title">Add Post </h4>
                                    <ol class="breadcrumb p-0 m-0">
                                        <li><a href="#">Post</a></li>
                                        <li><a href="#">Add Post</a></li>
                                        <li class="active">Add Post</li>
                                    </ol>
                                    <div class="clearfix"></div>
                                </div>
                            </div>
                        </div>


                        <div class="row">
                            <div class="col-sm-6">  
                                <?php if(isset($msg)){ ?>
                                <div class="alert alert-success" role="alert">
                                <strong>Well done!</strong> <?php echo htmlentities($msg);?>
                                </div>
                                <?php } ?>

                                <?php if(isset($error)){ ?>
                                <div class="alert alert-danger" role="alert">
                                <strong>Oh snap!</strong> <?php echo htmlentities($error);?>
                                </div>
                                <?php } ?>
                            </div>
                        </div>


                        <div class="row">
                            <div class="col-md-10 col-md-offset-1">
                                <div class="p-6">
                                    <div class="">
<form name="addpost" method="post" enctype="multipart/form-data">
 <div class="form-group m-b-20">
<label>Post Title</label>
<input type="text" class="form-control" id="posttitle" name="posttitle" placeholder="Enter title" required>
</div>

<div class="form-group m-b-20">
<label>Category</label>
<select class="form-control" name="category" id="category" onChange="getSubCat(this.value);" required>
<option value="">Select Category </option>
<?php
$ret=mysqli_query($con,"select id,CategoryName from  tblcategory where Is_Active=1");
while($result=mysqli_fetch_array($ret))
{    
?>
<option value="<?php echo htmlentities($result['id']);?>"><?php echo htmlentities($result['CategoryName']);?></option>
<?php } ?>
</select> 
</div>
    
<div class="form-group m-b-20">
<label>Sub Category</label>
<select class="form-control" name="subcategory" id="subcategory" required></select>
</div>
         
<div class="row">
<div class="col-sm-12">
 <div class="card-box">
<h4 class="m-b-30 m-t-0 header-title"><b>Post Details</b></h4>
<textarea class="summernote" name="postdescription" required></textarea>
</div>
</div>
</div>

<div class="row">
<div class="col-sm-12">
 <div class="card-box">
<h4 class="m-b-30 m-t-0 header-title"><b>Feature Image</b></h4>
<input type="file" class="form-control" id="postimage" name="postimage" required>
</div>
</div>
</div>

<button type="submit" name="submit" class="btn btn-success waves-effect waves-light">Save and Post</button>
 <button type="button" class="btn btn-danger waves-effect waves-light">Discard</button>
</form>
                                    </div>
                                </div>
                            </div>
                        </div>



                    </div>

                </div>

           <?php include('includes/footer.php');?>


            </div>

        </div>


<script src="assets/js/jquery.min.js"></script>
<script src="assets/js/bootstrap.min.js"></script>
<script src="../plugins/summernote/summernote.min.js"></script>
<script src="../plugins/select2/js/select2.min.js"></script>
<script>
jQuery(document).ready(function(){
    $('.summernote').summernote({
        height: 240
    });
});
</script>

    </body>
</html>
<?php } ?>
