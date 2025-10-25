// add hovered class in seleted list item
let list = document.querySelectorAll('.nav li');
function activelink(){
    list.forEach((item) =>
    item.classList.remove('hovered'));
    item.classList.add('hovered');
}
list.forEach((item) =>
item.addEventListener('mouseover', activelink));

let toggle = document.querySelector('.toggle');
let navigation = document.querySelector('.nav');
let main = document.querySelector('.main');

toggle.onclick = function(){
    navigation.classList.toggle('active');
    main.classList.toggle('active');
}
