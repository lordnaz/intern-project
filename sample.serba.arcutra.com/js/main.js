$(document).ready(function () {

    function destroySession() {
        $.ajax({
            url: "ajax_destroy.php",
            type: "post",
            data: "sure=1", //send a value to make sure we want to destroy it.
            success: function (data) {
                setTimeout(function () {
                    window.location.href = "index.php";
                }, 50);
            }
        });
    }

    $(".logout").click(function () {
        destroySession();
    });

    // Admin Page Setup
    $(".view-all-subscriber").show();
    $(".insert-new").hide();
    $(".success-page").hide();
    $(".unsuccess-page").hide();


    $(".read").click(function () {
        $(".view-all-subscriber").show();
        $(".insert-new").hide();
        $(".success-page").hide();
        $(".unsuccess-page").hide();
        location.reload();
    });

    $(".create").click(function () {
        $(".view-all-subscriber").hide();
        $(".insert-new").show();
        $(".success-page").hide();
        $(".unsuccess-page").hide();
    });

    // Main Page Setup
    $(".main-dashboard").show();
    $(".main-network").hide();

    $(".dash_click").click(function () {
        $(".main-dashboard").show();
        $(".main-network").hide();
        location.reload();
    });

    $(".net_click").click(function () {
        $(".main-dashboard").hide();
        $(".main-network").show();
    });


    $(".back_update_btn").click(function () {
        setTimeout(function () {
            window.location.href = "admin.php";
        }, 500);
    });


    $(".paid_btn").click(function () {
        var profit_id = $(this).attr("profit_id");

        console.log("profit_id: " + profit_id);

        if (profit_id) {
            $.ajax({
                url: "ajax_paid.php",
                method: 'POST',
                data: {profit_id},
                success: function (data) {
                    console.log("Ajax Data: " + data);
                    // console.log("Masok Ajax");
                    var response = data.split("|");

                    console.log("Response ajax: " + response[1]);

                    location.reload();

                }
            })
        }
    }); //. end of profit_id


    $(".delete").click(function () {
        var delete_id = $(this).attr("delete_id");

        console.log("delete_id: " + delete_id);

        if (delete_id) {
            $.ajax({
                url: "ajax_delete.php",
                method: 'POST',
                data: {delete_id},
                success: function (data) {
                    console.log("Ajax Data: " + data);
                    // console.log("Masok Ajax");
                    var response = data.split("|");

                    console.log("Response ajax: " + response[1]);

                    location.reload();

                }
            })
        }
    }); //. end of profit_id


    var canceling;

    $(function () {
        $(".login-form").validate({
            rules:
                    {
                        "email": {
                            required: true
                        },
                        "password": {
                            required: true
                        }
                    },
            submitHandler: function ()
            {
                var obj = $(".login-form");
                if (!obj.hasClass("disabled"))
                {
                    obj.addClass("disabled");
                    var serializeData = obj.serialize();

                    canceling = $.ajax({
                        type: "POST",
                        url: "ajax_login.php",
                        data: serializeData,
                        cache: true,
                        success: function (data) {
                            console.log("Ajax Data: " + data);
                            console.log("Masok Ajax");

                            var response = data.split("|");
                            console.log("Response ajax: " + response[0]);
                            if (response[0] == 1) {

                                if (response[1] == 1) {
                                    setTimeout(function () {
                                        window.location.href = "main.php";
                                    }, 500);
                                } else if (response[1] == 2) {
                                    var validator = $(".login-form").validate();
                                    validator.showErrors({
                                        "password": "Wrong Password",
                                    });
                                } else {
                                    var validator = $(".login-form").validate();
                                    validator.showErrors({
                                        "email": "Non Registered User",
                                    });
                                }
                            }
                            obj.removeClass("disabled");

                        }
                    })
                }
            }
        })
    })  // login-form


    $(function () {
        $(".register-form").validate({
            rules:
                    {
                        "username": {
                            required: true
                        },
                        "password": {
                            required: true
                        },
                        "fullname": {
                            required: true
                        },
                        "roles": {
                            required: true
                        },
                        "position": {
                            required: true
                        }
                       

                    },
            submitHandler: function ()
            {
                var obj = $(".register-form");
                if (!obj.hasClass("disabled"))
                {
                    obj.addClass("disabled");
                    var serializeData = obj.serialize();

                    canceling = $.ajax({
                        type: "POST",
                        url: "ajax_register.php",
                        data: serializeData,
                        cache: true,
                        success: function (data) {
                             console.log("Ajax Data: "+data);
                             console.log("Masok Ajax");

                            var response = data.split("|");
                            // console.log("Response ajax[0]: "+response[0]);
                            // console.log("Response ajax[1]: "+response[1]);
                            if (response[0] == 1) {
                                $(".success-page").show();
                                $(".view-all-subscriber").hide();
                                $(".insert-new").hide();
                                $(".unsuccess-page").hide();
                                $(".register-form")[0].reset();
console.log("Ajax Data: "+data);
                            } else {

                                $(".success-page").hide();
                                $(".view-all-subscriber").hide();
                                $(".insert-new").hide();
                                $(".unsuccess-page").show();
                                $(".register-form")[0].reset();
console.log("Ajax Data: "+data);
                            }
                            obj.removeClass("disabled");

                        }
                    })
                }
            }
        })
    })  // register-form



    $(function () {
        $(".update-form").validate({
            rules:
                    {
                        "id": {
                            required: true
                        }
//                        "phoneno": {
//                            required: true
//                        },
//                        "email": {
//                            required: true
//                        },
//                        "division": {
//                            required: true
//                        },
//                        "hod": {
//                            required: true
//                        },
//                        "address": {
//                            required: true
//                        },
//                        "postcode": {
//                            required: true
//                        },
//                        "phoneno_comp": {
//                            required: true
//                        }

                    },
            submitHandler: function ()
            {
                var obj = $(".update-form");
                if (!obj.hasClass("disabled"))
                {
                    obj.addClass("disabled");
                    var serializeData = obj.serialize();

                    canceling = $.ajax({
                        type: "POST",
                        url: "ajax_update.php",
                        data: serializeData,
                        cache: true,
                        success: function (data) {
                            console.log("Ajax Data: " + data);
                            console.log("Masok Ajax Update");

                            var response = data.split("|");

                            setTimeout(function () {
                                window.location.href = "admin.php";
                            }, 500);

                            obj.removeClass("disabled");

                        }
                    })
                }
            }
        })
    })  // update-form


    $(function () {
        $(".profit-form").validate({
            rules:
                    {
                        "user_id": {
                            required: true
                        },
                        "date": {
                            required: true
                        },
                        "modal": {
                            required: true
                        },
                        "profit": {
                            required: true
                        },
                        "percentage": {
                            required: true
                        },
                        "total": {
                            required: true
                        }

                    },
            submitHandler: function ()
            {
                var obj = $(".profit-form");
                if (!obj.hasClass("disabled"))
                {
                    obj.addClass("disabled");
                    var serializeData = obj.serialize();

                    canceling = $.ajax({
                        type: "POST",
                        url: "ajax_profit.php",
                        data: serializeData,
                        cache: true,
                        success: function (data) {
                            console.log("Ajax Data: " + data);
                            console.log("Masok Ajax");

                            var response = data.split("|");
                            // console.log("Response ajax[0]: "+response[0]);
                            // console.log("Response ajax[1]: "+response[1]);
                            location.reload();
                            $(".register-form")[0].reset();
                            // if(response[8]==1){



                            // }
                            // else{


                            // }
                            obj.removeClass("disabled");

                        }
                    })
                }
            }
        })
    })  // profit-form

});