const body = document.querySelector('#body');
const sectionLeft = document.querySelector('.sectionLeft');
const sectionLeftContImg = document.querySelector('.sectionLeft .contImg');
const sectionRight = document.querySelector('.sectionRight');
const sectionRightContImg = document.querySelector('.sectionRight .contImg');

const formLogin = document.querySelector('form.login');
const formRegister = document.querySelector('form.register');
const formCode = document.querySelector('form.code');
const formRecuperaPass = document.querySelector('form.recuperaPass');
const registerNow = document.querySelectorAll('.registerNow');
const irRecuperaPass = document.querySelector('.irRecuperaPass');
const irFormCode = document.querySelectorAll('.irFormCode');

const actionGoBack = document.querySelector('.actionGoBack');
const filterMask = document.querySelectorAll('.filterMask');
const contForm = document.querySelectorAll('.contForm');
let selector = 0;

let screenWidth = window.innerWidth;
let screenHeight = window.innerHeight;

function reportWindowSize() {
    screenWidth = window.innerWidth;
    screenHeight = window.innerHeight;
    resetAllAction();
}

window.addEventListener('resize', reportWindowSize);

function hoverMask() {
    filterMask.forEach((item, index) => {
        item.style.width = '100%';
        item.style.transform = 'translate(0%, 0)';
        if (selector === 0) {
            if (index === selector) {
                item.style.transform = 'translate(100%, 0)';
            }
        } else if (selector === 1) {
            if (index === selector) {
                item.style.transform = 'translate(-100%, 0)';
            }
        }
    })
}

hoverMask();
sectionLeft.addEventListener('mouseenter', (e) => {
    selector = 0;
    hoverMask();
})
sectionRight.addEventListener('mouseenter', (e) => {
    selector = 1;
    hoverMask();
})
sectionLeftContImg.addEventListener('click', (e) => {
    sectionRight.style.zIndex = '2';
    sectionLeft.style.zIndex = '3';

    if (screenHeight > (screenWidth * 1.15)) {
        sectionLeft.style.height = '100%';
    } else {
        sectionLeft.style.width = '100%';
        contForm.forEach((item, index) => {
            if (index === 0) {
                item.style.transform = 'translate(0, 0)';
            }
        })
    }

    actionGoBack.classList.add('left');
    body.classList.add('activeForm');
});


sectionRightContImg.addEventListener('click', (e) => {
    sectionLeft.style.zIndex = '2';
    sectionRight.style.zIndex = '3';

    if (screenHeight > (screenWidth * 1.15)) {
        sectionRight.style.transform = 'translateY(0%)';
        sectionRight.style.height = '100%';
    } else {
        sectionRight.style.width = '100%';
        contForm.forEach((item, index) => {
            if (index === 1) {
                item.style.transform = 'translate(0, 0)';
            }
        })
    }

    actionGoBack.classList.add('right');
    body.classList.add('activeForm');
});

function resetAllAction() {
    if (screenHeight > (screenWidth * 1.15)) {
        contForm.forEach((item, index) => {
            if (index === 0) {
                item.style.transform = 'translate(0, 0)';
            }
            if (index === 1) {
                item.style.transform = 'translate(0, 0)';
            }
        });

        sectionRight.style.transform = 'translateY(100%)';
        sectionRight.style.height = '50%';
        sectionLeft.style.height = '50%';
        sectionRight.style.width = '100%';
        sectionLeft.style.width = '100%';
    } else {
        contForm.forEach((item, index) => {
            sectionLeft.style.width = '50%';
            sectionRight.style.width = '50%';
            sectionRight.style.height = '100%';
            sectionLeft.style.height = '100%';
            sectionRight.style.transform = 'translateY(0 )';
            if (index === 0) {
                item.style.transform = 'translate(-100%, 0)';
            }
            if (index === 1) {
                item.style.transform = 'translate(100%, 0)';
            }
        });
    }
    actionGoBack.classList.remove('right');
    actionGoBack.classList.remove('left');
    body.classList.remove('activeForm');
    body.classList.remove('activeRegister');
    formLogin.classList.remove('inactive');
    formRegister.classList.remove('inactive');
    formRegister.classList.remove('active');
    formRecuperaPass.classList.remove('inactive');
    formRecuperaPass.classList.remove('active');
    formCode.classList.remove('active');
}

actionGoBack.addEventListener('click', (e) => {
    resetAllAction()
})
registerNow.forEach((item, index) => {
    item.addEventListener('click', (e) => {
        formLogin.classList.add('inactive');
        formRegister.classList.add('active');
        body.classList.add('activeRegister');
        formRecuperaPass.classList.remove('active');
        formRecuperaPass.classList.add('inactive');
    })
})
irRecuperaPass.addEventListener('click', (e) => {
    formLogin.classList.add('inactive');
    formRecuperaPass.classList.add('active');
})
/*
irFormCode.forEach((item, index) => {
    item.addEventListener('click', (e) => {
        formLogin.classList.add('inactive');
        formRegister.classList.remove('active')
        formRegister.classList.toggle('inactive');
        formCode.classList.add('active');
        body.classList.remove('activeRegister');
    })
})*/

const passwordEye = document.querySelectorAll('.passwordEye');
const inputPassword = document.querySelectorAll('input.passwordChangeEye');

passwordEye.forEach((item, index) => {
    item.addEventListener('click', (e) => {
        passwordEye.forEach((x)=>{
            x.classList.toggle('active');
        });
        inputPassword.forEach((x)=>{
            if(x.type === "password"){
                x.type = "text";
            }else{
                x.type = "password";
            }
        });
    })
});
