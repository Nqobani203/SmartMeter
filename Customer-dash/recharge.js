/*$(document).ready(function(){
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
});*/