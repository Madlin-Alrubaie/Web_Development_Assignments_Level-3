// حساب المبلغ المتبقي تلقائياً باستخدام jQuery
$(document).ready(function () {
    $("#price, #coupon").on("keyup change", function () {
        $("#remaining").val($("#price").val() - $("#coupon").val());
    });
});
