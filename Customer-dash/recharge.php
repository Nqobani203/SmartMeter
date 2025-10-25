<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recharge</title>
    <link rel="stylesheet" href="recharge.css">
</head>
<body>
    <form action="recharge.inc.php" class="form" method="post">
        <h1>Recharge Your Accounts</h1>
        <label >Water Voucher</label><br>
        <input type="text" class="input" name="waterVoucher" id="waterVoucher" placeholder="Enter Voucher"><br>
        <label >Electricity Voucher</label><br>
        <input type="text" class="input" name="eleVoucher" id="eleVoucher" placeholder="Enter Voucher"><br>
        <input name="submit" type="submit" value="Recharge">Recharge</input>

    </form>
    <!--<script>
        $(document).ready(function(){
    $('#myForm').submit(function(event){
        event.preventDefault();
        var eleVoucher = $("input[name=waterVoucher']").val();
        var waterVoucher = $("input[name='eleVoucher']").val();
        $.ajax({
            url: "recharge.inc.php",
            type: "POST",
            data: {
                waterVoucher: waterVoucher,
                eleVoucher: eleVoucher,
                submit: true
            },
            success: function(response){
                alert("Voucher is being processed!"); 
            },
            error: function(xhr, status, error){
                alert("Error: " + xhr.responseText);
            }
        });
    });
});
    </script>-->
</body>
</html>