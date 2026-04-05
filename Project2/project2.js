// Joshua Ciffer Project 2
/*
DATABASE INFO
DESIGNERS
(101, 'Walter', 'Gropius', '!A1@bc', '2015551234', 'walter.gropius@luxe.com'),
(102, 'Marcel', 'Breuer', '@B2#de', '2025552345', 'marcel.breuer@luxe.com'),
(103, 'Ludwig', 'Mies', '#C3$fg', '2035553456', 'ludwig.mies@luxe.com'),
(104, 'Le', 'Corbusier', '$D4%hi', '2045554567', 'le.corbusier@luxe.com'),
(105, 'Alvar', 'Aalto', '%E5^jk', '2055555678', 'alvar.aalto@luxe.com'),
(106, 'Eileen', 'Gray', '^F6&lm', '2065556789', 'eileen.gray@luxe.com'),
(107, 'Frank', 'Wright', '&G7*no', '2075557890', 'frank.wright@luxe.com'),
(108, 'Raymond', 'Hood', '*H8!pq', '2085558901', 'raymond.hood@luxe.com'),
(109, 'Richard', 'Neutra', '!I9@rs', '2095559012', 'richard.neutra@luxe.com'),
(110, 'Philip', 'Johnson', '@J1#tu', '2105550123', 'philip.johnson@luxe.com');

CLIENTS
(201, 'James', 'Whitman'),
(202, 'Clara', 'Bennett'),
(203, 'Henry', 'Lockwood'),
(204, 'Evelyn', 'Carter'),
(205, 'Arthur', 'Sinclair'),
(206, 'Margaret', 'Hughes'),
(207, 'Edward', 'Donovan'),
(208, 'Florence', 'Bishop'),
(209, 'Theodore', 'Morrison'),
(210, 'Beatrice', 'Ellis');

CLIENT INFO
(201, '12', 'Maple Ave', 'Newark', 'NJ', '07102', '9735551111'),
(202, '45', 'Broad St', 'Jersey City', 'NJ', '07302', '2015552222'),
(203, '78', 'Elm St', 'Hoboken', 'NJ', '07030', '5515553333'),
(204, '23', 'Oak Lane', 'Paterson', 'NJ', '07501', '8625554444'),
(205, '56', 'Pine Rd', 'Elizabeth', 'NJ', '07201', '9085555555'),
(206, '89', 'Cedar St', 'Trenton', 'NJ', '08608', '6095556666'),
(207, '34', 'Birch Ave', 'Camden', 'NJ', '08102', '8565557777'),
(208, '67', 'Willow Dr', 'Passaic', 'NJ', '07055', '9735558888'),
(209, '91', 'Chestnut St', 'Union City', 'NJ', '07087', '2015559999'),
(210, '15', 'Spruce St', 'Bayonne', 'NJ', '07002', '5515550000');

DESIGN SERVICES
(301, 201, '2026-04-10', '10:00:00'),
(302, 202, '2026-04-11', '11:30:00'),
(303, 203, '2026-04-12', '09:00:00'),
(304, 204, '2026-04-13', '14:00:00'),
(305, 205, '2026-04-14', '13:00:00'),
(306, 206, '2026-04-15', '15:30:00'),
(307, 207, '2026-04-16', '10:30:00'),
(308, 208, '2026-04-17', '12:00:00'),
(309, 209, '2026-04-18', '16:00:00'),
(310, 210, '2026-04-19', '11:00:00');

DESIGN SPECS
(401, 201, 'Interior Design', 5000.00),
(402, 202, 'Kitchen Remodel', 7500.00),
(403, 203, 'Bathroom Design', 4000.00),
(404, 204, 'Office Layout', 3000.00),
(405, 205, 'Landscape Design', 6000.00),
(406, 206, 'Lighting Design', 2500.00),
(407, 207, 'Living Room Design', 4500.00),
(408, 208, 'Bedroom Design', 3500.00),
(409, 209, 'Dining Area Design', 3200.00),
(410, 210, 'Full Home Design', 12000.00);
*/

function validate() {
    const firstName = document.getElementById('firstName').value.trim().toLowerCase();
    const lastName = document.getElementById('lastName').value.trim().toLowerCase();
    const password = document.getElementById('password').value;
    const ID = document.getElementById('ID').value.trim();
    const phone = document.getElementById('phone').value.trim();
    const emailConfirm = document.getElementById('emailConfirm').checked;
	const email = document.getElementById('email').value.trim().toLowerCase();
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
    if(!/^[!@#$%^&*](?=.*[A-Z])(?=.*[0-9])(?=.*[!@#$%^&*]).{0,5}$/.test(password)) {
        alert("The user password should contain a max of 6 characters and should start with a special character and have at least 1 uppercase letter, one special character, one numeric character.");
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
	if(!validate()) {
        e.preventDefault(); 
    }
});

window.onpageshow = function(event) {
    if (event.persisted) {
        document.getElementById("login").reset();
    }
};