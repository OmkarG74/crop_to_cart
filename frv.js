function validateform() {
    var emailP = /^([a-zA-Z0-9._-]+)@([a-zA-Z0-9-]+)\.([a-z]+)(\.[a-z]+)?$/;
    var phoneP = /^[789]{1}[0-9]{9}$/;

    var address="";
    var farmlocation="";
    var bankaccountno="";
    var name = document.getElementById("f").value;
    var email = document.getElementById("e1").value;
    var password = document.getElementById("password").value;
    var Phoneno = document.getElementById("contact_number").value;
    address = document.getElementById("a1").value;
    farmlocation = document.getElementById("fl").value;
    bankaccountno = document.getElementById("ban").value;
    var UGender = "";
    var Gender = document.getElementsByName("Gender");
    for (var i = 0; i < Gender.length; i++) {
        if (Gender[i].checked) {
            UGender = Gender[i].value;
        }
    }

    var croptype = "";
    var Crops = document.getElementsByName("Cropsgrown");
    for (var i = 0; i < Crops.length; i++) {
        if (Crops[i].checked) {
            croptype += " " + Crops[i].value;
        }
    }

    if (name.trim() == "") {
        alert("ENTER YOUR NAME");
        return false;
    } 
    else if (!emailP.test(email)) {
        alert("ENTERED EMAIL IS INVALID");
        return false;
    } 
    else if (password.trim() == "") {
        alert("ENTER YOUR PASSWORD");
        return false;
    }

    else if (password.trim().length < 6 || password.trim().length > 10) {
        alert("PASSWORD LENGTH SHOULD NOT BE LESS THAN 6 OR MORE THAN 10");
        return false;
    }
    else if (password.search(/[A-Z]/) == -1) {
        alert("PASSWORD SHOULD CONTAIN AT LEAST ONE UPPERCASE ALPHABET");
        return false;
    }
    else if (password.search(/[a-z]/) == -1) {
        alert("PASSWORD SHOULD CONTAIN AT LEAST ONE LOWERCASE ALPHABET");
        return false;
    }
    else if (password.search(/[0-9]/) == -1) {
        alert("PASSWORD SHOULD CONTAIN AT LEAST ONE DIGIT");
        return false;
    }
    else if (password.search(/[\~\@\!\#\$\%\^\&\*\+\;\:\.]/) == -1) {
        alert("PASSWORD SHOULD CONTAIN AT LEAST ONE SPECIAL CHARACTER");
        return false;
    }
    else if (!phoneP.test(Phoneno)) {
        alert("ENTERED PHONE NUMBER IS INVALID");
        return false;
    }
    else if (UGender == "") {
        alert("SELECT YOUR GENDER");
        return false;
    }
    else if (croptype == "") {
        alert("SELECT AT LEAST ONE CROP TYPE");
        return false;
    }
    return true;
}

function validateform2() {
    var emailP = /^([a-zA-Z0-9._-]+)@([a-zA-Z0-9-]+)\.([a-z]+)(\.[a-z]+)?$/;
    var email = document.getElementById("el").value;
    var password = document.getElementById("passwordl").value;
    if (!emailP.test(email)) {
        alert("ENTERED EMAIL IS INVALID");
        return false;
    }
     else if (password.trim() == "") {
        alert("ENTER YOUR PASSWORD");
        return false;
    }

    else if (password.trim().length < 6 || password.trim().length > 10) {
        alert("PASSWORD LENGTH SHOULD NOT BE LESS THAN 6 OR MORE THAN 10");
        return false;
    }
    else if (password.search(/[A-Z]/) == -1) {
        alert("PASSWORD SHOULD CONTAIN AT LEAST ONE UPPERCASE ALPHABET");
        return false;
    }
    else if (password.search(/[a-z]/) == -1) {
        alert("PASSWORD SHOULD CONTAIN AT LEAST ONE LOWERCASE ALPHABET");
        return false;
    }
    else if (password.search(/[0-9]/) == -1) {
        alert("PASSWORD SHOULD CONTAIN AT LEAST ONE DIGIT");
        return false;
    }
    else if (password.search(/[\~\@\!\#\$\%\^\&\*\+\;\:\.]/) == -1) {
        alert("PASSWORD SHOULD CONTAIN AT LEAST ONE SPECIAL CHARACTER");
        return false;
    }
    return true;
}
