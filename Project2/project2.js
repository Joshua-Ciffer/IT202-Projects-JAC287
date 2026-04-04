// Joshua Ciffer Project 2
const users = [
    {firstName:"josh", lastName:"ciffer", password:"@A1@b2", ID:"111", phone:"1111111111", email:"josh@mail.com"},
    {firstName:"john", lastName:"doe", password:"#C3$d4", ID:"222", phone:"2222222222", email:"john@mail.com"},
    {firstName:"jane", lastName:"doe", password:"$E5%f6", ID:"333", phone:"3333333333", email:"jane@mail.com"},
    {firstName:"billy", lastName:"bob", password:"%G7&h8", ID:"444", phone:"4444444444", email:"billy@mail.com"},
    {firstName:"tom", lastName:"jerry", password:"&I9*j0", ID:"555", phone:"5555555555", email:"tom@mail.com"},
    {firstName:"tony", lastName:"soprano", password:"*K1!l2", ID:"666", phone:"6666666666", email:"tony@mail.com"},
    {firstName:"walter", lastName:"white", password:"!M3^n4", ID:"777", phone:"7777777777", email:"walter@mail.com"},
    {firstName:"jimmy", lastName:"mcgill", password:"^O5@p6", ID:"888", phone:"8888888888", email:"jimmy@mail.com"},
    {firstName:"rich", lastName:"roarers", password:"@Q7#r8", ID:"999", phone:"9999999999", email:"rich@mail.com"},
    {firstName:"maura", lastName:"deek", password:"#S9$t0", ID:"000", phone:"0000000000", email:"maura@mail.com"}
];

function validate() {
    const firstName = document.getElementById('firstName').value.trim();
    const lastName = document.getElementById('lastName').value.trim();
    const password = document.getElementById('password').value;
    const ID = document.getElementById('ID').value.trim();
    const phone = document.getElementById('phone').value.trim();
    const emailConfirm = document.getElementById('emailConfirm').checked;
    const email = document.getElementById('email').value.trim();
    if(!/^[A-Za-z]+$/.test(firstName)) {
        alert("First name must contain only letters.");
        document.getElementById('firstName').focus();
        return false;
    }
    if(!/^[A-Za-z]+$/.test(lastName)) {
        alert("Last name must contain only letters.");
        document.getElementById('lastName').focus();
        return false;
    }
    if(!/^[!@#$%^&*](?=.*[A-Z])(?=.*[0-9])(?=.*[!@#$%^&*].*[!@#$%^&*]).{0,5}$/.test(password)) {
        alert("The user password should contain a max of 6 characters and should start with a special character and have at least 1 uppercase letter, one special character, one numeric character.");
        document.getElementById('password').focus();
        return false;
    }
	if(!/^[!@#$%^&*](?=.*[!@#$%^&*])(?=.*[A-Z])(?=.*[0-9]).{5}$/.test(password)) {
        alert("Designer's password must be exactly 6 characters, start with a special character, include at least one additional special character, one uppercase letter, and one number.");
        document.getElementById('password').focus();
        return false;
    }

    if(!/^\d{3}$/.test(ID)) {
        alert("The Designer ID field should contain a 3 digit number.");
        document.getElementById('ID').focus();
        return false;
    }
    if(!/^\d{3}[- ]?\d{3}[- ]?\d{4}$/.test(phone)) {
        alert("The user phone number should consist of 10 digits which can be delineated either by spaces or dashes and contain the designer’s extension number.");
        document.getElementById('phone').focus();
        return false;
    }
    if(emailConfirm) {
        if(!/^[\w.-]+@[\w.-]+\.[A-Za-z]{1,4}$/.test(email)) {
            alert("The email address must contain an @ followed by a period and an email domain that consists of 1 to 4 characters.");
            document.getElementById('email').focus();
            return false;
        }
    }
    return true;
}

function verify() {
    const firstName = document.getElementById('firstName').value.trim().toLowerCase();
    const lastName = document.getElementById('lastName').value.trim().toLowerCase();
    const password = document.getElementById('password').value;
    const ID = document.getElementById('ID').value.trim();
    let phone = document.getElementById('phone').value.trim();
	phone = phone.replace(/[- ]/g, "");
    const emailConfirm = document.getElementById('emailConfirm').checked;
    const email = document.getElementById('email').value.trim().toLowerCase();
    const transaction = document.getElementById('transaction').value;
    const userFound = users.some(user =>
        user.firstName === firstName &&
        user.lastName === lastName &&
        user.password === password &&
        user.ID === ID &&
        user.phone === phone &&
        (!emailConfirm || user.email === email)
    );
    if(userFound) {
        alert(`Welcome ${firstName} ${lastName}! Transaction type: ${transaction}`);
    } else {
        alert(`${firstName} ${lastName} cannot be found.`);
    }
}

function passwordVisibility() {
    const password = document.getElementById("password");
    password.type = password.type === "password" ? "text" : "password";
}

function emailVisibility() {
    let checkbox = document.getElementById("emailConfirm");
    let label = document.getElementById("emailLabel");
    if (checkbox.checked) {
        label.textContent = "Email (REQUIRED):";
    } else {
        label.textContent = "Email:";
    }
}

document.getElementById('login').addEventListener('submit', function(e) {
    e.preventDefault();
    if(validate()) {
        verify();
    }
});