<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">

</head>
 

<body>
    <div class="container">
        <div class="header">
         <img src="logo.png" alt="University Logo" class="logo">
        
         <h1> Registration</h1>
        </div>

   <form id="registerForm">
       
        
       <label>Applicant Name</label><br>
       <input type="text" name="applicant_name" id="applicant_name">
       <span class="error" id="nameError"></span><br>
        <label>Father Name</label><br>
        <input type="text" name="father_name" id="father_name">
        <span class="error" id="fatherError"></span><br>
        <label>CNIC</label><br>
        <input type="text" name="cnic" id="cnic">
        <span class="error" id="cnicError"></span><br>
        <label>Email Address</label><br>
        <input type="email" name="email" id="email">
        <span class="error" id="emailError"></span><br>
        <label>Date Of Birth</label><br>
        <input type="date" name="dob" id="dob">
        <span class="error" id="dobError"></span>
         <label>Home Address</label><br>
        <textarea name="address" id="address"></textarea>
        <span class="error" id="addressError"></span>
        <label> Department</label><br>
        <select name="department" id="department">
    <option value="">Select Department</option>
    <option value="BSIT">BSIT</option>
    <option value="BSCS">BSCS</option>
    <option value="BBA">BBA</option>
    <option value="BSENG">BSENG</option>
</select>
<span class="error" id="departmentError"></span>
        <label>Gender</label><br>
        <div class="gender">
            <label>
            <input type="radio" name="gender" value="male"> Male
            <input type="radio" name="gender" value="female"> Female
            <span class="error" id="genderError"></span><br>
        </div>
        <label>Password</label><br>
        <input type="password" name="password" id="password">
        <span class="error" id="passwordError"></span><br>
        <button type="submit" >Submit</button>
         </div>


    </form>
    
    <script src="jquery-4.0.0.min.js"></script>
    <script>
$(document).ready(function(){

    $("#registerForm").submit(function(event){

        event.preventDefault();

        // Purane error messages hatao
        $(".error").html("");

        let valid = true;

        // Applicant Name
        if($("#applicant_name").val().trim()=="")
        {
            $("#nameError").html("Please enter Applicant Name");
            valid = false;
        }

        // Father Name
        if($("#father_name").val().trim()=="")
        {
            $("#fatherError").html("Please enter Father Name");
            valid = false;
        }

        // CNIC
        if($("#cnic").val().trim()=="")
        {
            $("#cnicError").html("Please enter CNIC");
            valid = false;
        }
        else if(!/^[0-9]{13}$/.test($("#cnic").val()))
        {
            $("#cnicError").html("CNIC must be 13 digits");
            valid = false;
        }

        // Email
        if($("#email").val().trim()=="")
        {
            $("#emailError").html("Please enter Email");
            valid = false;
        }

        // Date of Birth
        if($("#dob").val()=="")
        {
            $("#dobError").html("Please select Date of Birth");
            valid = false;
        }

        // Address
        if($("#address").val().trim()=="")
        {
            $("#addressError").html("Please enter Address");
            valid = false;
        }

        // Department
        if($("#department").val()=="")
        {
            $("#departmentError").html("Please select Department");
            valid = false;
        }

        // Gender
        if($("input[name='gender']:checked").length==0)
        {
            $("#genderError").html("Please select Gender");
            valid = false;
        }

        // Password
        if($("#password").val()=="")
        {
            $("#passwordError").html("Please enter Password");
            valid = false;
        }
        else if($("#password").val().length<6)
        {
            $("#passwordError").html("Password must be at least 6 characters");
            valid = false;
        }

        // Agar validation fail ho jaye to AJAX mat chalao
        if(valid==false)
        {
            return;
        }

        // AJAX
        $.ajax({

            url:"register.php",
            type:"POST",
            data:$("#registerForm").serialize(),

            success:function(response){

                response = response.trim();

                if(response=="success")
                {
                    alert("Registration Successful!\nOTP has been sent to your Email.");
                    window.location="verify.php";
                }
                else
                {
                    $("#result").html("<span style='color:red;font-weight:bold;'>"+response+"</span>");
                }

            }

        });

    });

});
</script>
   <div id="result"></div>
</body>
</html>