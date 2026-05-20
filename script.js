// HEADER SCROLL

const header = document.querySelector('header');

function fixedNavbar(){
	if(header){
		header.classList.toggle('scroll', window.pageYOffset > 0);
	}
}
window.addEventListener('scroll', fixedNavbar);

// MENU
const menu = document.querySelector('#menu-btn');

if(menu){
	menu.addEventListener('click', () => {
		const nav = document.querySelector('.navbar');
		if(nav){
			nav.classList.toggle('active');
		}
	}); }
// USER BOX
const userBtn = document.querySelector('#user-btn');

if(userBtn){
	userBtn.addEventListener('click', () => {
		const userBox = document.querySelector('.user-box');
		if(userBox){
			userBox.classList.toggle('active');
		}
	});
}

// SLIDER
const leftArrow = document.querySelector('.leftArrow');
const rightArrow = document.querySelector('.rightArrow');
const slider = document.querySelector('.slider');
const dots = document.querySelectorAll('.dot');
const allSlides = document.querySelectorAll('.slider_slider');

if(slider && leftArrow && rightArrow && allSlides.length > 0){

	let currentSlide = 0;
	const totalSlides = allSlides.length;

	function updateDots(){
		dots.forEach((dot, index)=>{
			dot.classList.toggle('active', index === currentSlide);
		});
	}

	function gotoSlide(slideIndex){
		if(slideIndex < 0){
			slideIndex = totalSlides - 1;
		}
		else if(slideIndex >= totalSlides){
			slideIndex = 0;
		}

		currentSlide = slideIndex;

		const slideWidth = slider.clientWidth;
		slider.scrollTo({
			left: slideWidth * currentSlide,
			behavior: "smooth"
		});
	}

	rightArrow.addEventListener('click', () => {
		gotoSlide(currentSlide + 1);
		updateDots();
	});

	leftArrow.addEventListener('click', () => {
		gotoSlide(currentSlide - 1);
		updateDots();
	});
}