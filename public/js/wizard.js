const contDotsWizard = document.querySelector('.contControls .dots');
const contItemWizard = document.querySelector('.contWizard .contItem');
const itemWizard = document.querySelectorAll('.contWizard .contItem .item');
const itemLength = itemWizard.length;
let startingPoint = 0;
//control
const controlsLeft = document.querySelector('.contControls .left');
const controlsRight = document.querySelector('.contControls .right');
itemWizard.forEach((item, index) => {
  contDotsWizard.innerHTML += '<span class="itemDot"> <span class="text"> ' + (index + 1) + ' </span> </span>';
  item.style.width = ''+ (100 / itemLength) +'%';
})
contItemWizard.style.width = ''+ (100 * itemLength) +'%';
const dotWizard = document.querySelectorAll('.contControls .dots .itemDot');
function startWizard() {
  itemWizard.forEach((item, index) => {
    if(startingPoint === index) {
      dotWizard.forEach((x,i) => {
        if(i===index){
          x.classList.add('active');
        } else {
          x.classList.remove('active');
        }
      })
    }
  })
  if (startingPoint <= 0 ) {
    controlsLeft.style.opacity = '0'; controlsRight.style.opacity = '1';
  } else if(startingPoint >= (itemLength - 1)){
    controlsRight.style.opacity = '0'; controlsLeft.style.opacity = '1';
  } else {
    controlsLeft.style.opacity = '1'; controlsRight.style.opacity = '1';
  }
  contItemWizard.style.transform = 'translateX(-'+ ((100 / itemLength) * startingPoint) +'%)';
}
startWizard();

dotWizard.forEach((item, index) => {//dots
  item.addEventListener('click', (e) => {
    startingPoint = index;
    startWizard();
  })
})

const internalSteps = document.querySelector('.internalSteps');

controlsLeft.addEventListener('click', (e) => {//back
  if(! (startingPoint <= 0)){startingPoint -= 1;
    internalSteps.classList.add('inactive');
    startWizard();
  }
})
controlsRight.addEventListener('click', (e) => {//next
    window.form = $(controlsRight.form);
    window.objValidator = window.form.validate();
    if (window.form.valid()) {
        if (!(startingPoint >= (itemLength - 1))) {
            internalSteps.classList.remove('inactive');
            startingPoint += 1;
            startWizard();
        }
    }
})
