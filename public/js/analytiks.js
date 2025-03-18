console.log('Hello, my js, it is analytiks');

function toggleActive(button) {
    const buttons = document.querySelectorAll('.list-group-item');
    buttons.forEach(btn => {
        btn.classList.remove('active');
    });
    button.classList.add('active');
}

function toggleActive(button) {
    const buttons = document.querySelectorAll('.list-group-item');
    buttons.forEach(btn => btn.classList.remove('active'));

    button.classList.add('active');

    const customValue = button.getAttribute('value');
    const result = groups.find(item => item.name === customValue);

    console.log(customValue);
    console.log(result);
}

