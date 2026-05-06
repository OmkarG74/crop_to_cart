function validateform3() {
    var emailP = /^([a-zA-Z0-9._-]+)@([a-zA-Z0-9-]+)\.([a-z]+)(\.[a-z]+)?$/;
    var phoneP = /^[0-9]{10}$/;

    var name = document.getElementById("n3").value;
    var email = document.getElementById("e3").value;
    var password = document.getElementById("p3").value;
    var contact_number = document.getElementById("c3").value
    var address = document.getElementById("a3").value;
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
    else if (!phoneP.test(contact_number)) {
        alert("ENTERED PHONE NUMBER IS INVALID");
        return false;
    }
    else if (address.trim() == "") {
        alert("ENTER YOUR ADDRESS");
        return false;
    }
    return true;
}

function validateform4() {
    var emailP = /^([a-zA-Z0-9._-]+)@([a-zA-Z0-9-]+)\.([a-z]+)(\.[a-z]+)?$/;

    var email = document.getElementById("e4").value;
    var password = document.getElementById("p4").value;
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