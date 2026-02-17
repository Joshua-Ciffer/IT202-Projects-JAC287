// Joshua Ciffer Project 1
const users = [
    {firstName:"josh", lastName:"ciffer", password:"@A1b2", ID:"111", phone:"1111111111", email:"josh@mail.com"},
    {firstName:"john", lastName:"doe", password:"#C3d4", ID:"222", phone:"2222222222", email:"john@mail.com"},
    {firstName:"jane", lastName:"doe", password:"$E5f6", ID:"333", phone:"3333333333", email:"jane@mail.com"},
    {firstName:"billy", lastName:"bob", password:"%G7h8", ID:"444", phone:"4444444444", email:"billy@mail.com"},
    {firstName:"tom", lastName:"jerry", password:"&I9j0", ID:"555", phone:"5555555555", email:"tom@mail.com"},
    {firstName:"tony", lastName:"soprano", password:"*K1l2", ID:"666", phone:"6666666666", email:"tony@mail.com"},
    {firstName:"walter", lastName:"white", password:"!M3n4", ID:"777", phone:"7777777777", email:"walter@mail.com"},
    {firstName:"jimmy", lastName:"mcgill", password:"^O5p6", ID:"888", phone:"8888888888", email:"jimmy@mail.com"},
    {firstName:"rich", lastName:"roarers", password:"~Q7r8", ID:"999", phone:"9999999999", email:"rich@mail.com"},
    {firstName:"maura", lastName:"deek", password:"@S9t0", ID:"000", phone:"0000000000", email:"maura@mail.com"}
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
    if(!/^[@#$%^&*!][A-Z0-9a-z@#$%^&*!]{0,5}$/.test(password) || !/[A-Z]/.test(password) || !/[0-9]/.test(password)) {
        alert("Designer's password must contain at least one capital letter, at least one number, one special character, start with a special character, and be no more than 6 characters long. Please re-enter.");
        document.getElementById('password').focus();
        return false;
    }
    if(!/^\d{3}$/.test(ID)) {
        alert("Designer ID must be exactly 3 digits.");
        document.getElementById('ID').focus();
        return false;
    }
    if(!/^\d{3}[- ]?\d{3}[- ]?\d{4}$/.test(phone)) {
        alert("Phone number must be 10 digits (can include dashes or spaces).");
        document.getElementById('phone').focus();
        return false;
    }
    if(emailConfirm) {
        if(!/^[\w.-]+@[\w.-]+\.[A-Za-z]{1,4}$/.test(email)) {
            alert("Enter a valid email address.");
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

document.getElementById('login').addEventListener('submit', function(e) {
    e.preventDefault();
    if(validate()) {
        verify();
    }
});