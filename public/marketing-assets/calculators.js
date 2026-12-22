const foodForm = document.getElementById('food-cost-form');
const priceForm = document.getElementById('menu-price-form');
const formatNumber = value => value.toLocaleString('en-IN', {
    minimumFractionDigits: 2,
    maximumFractionDigits: 2,
});

if (foodForm) {
    foodForm.querySelector('button[type=submit]').disabled = false;
    const ingredients = document.getElementById('ingredients');
    const result = foodForm.querySelector('output');
    const clearResult = () => { result.textContent = ''; };
    foodForm.addEventListener('input', clearResult);
    document.getElementById('add-ingredient').addEventListener('click', () => {
        const row = ingredients.firstElementChild.cloneNode(true);
        row.querySelectorAll('input').forEach(input => { input.value = ''; });
        ingredients.append(row);
        row.querySelector('input').focus();
        clearResult();
    });
    document.getElementById('remove-ingredient').addEventListener('click', () => {
        if (ingredients.children.length > 1) {
            ingredients.lastElementChild.remove();
            clearResult();
        }
    });
    foodForm.addEventListener('submit', event => {
        event.preventDefault();
        if (!foodForm.reportValidity()) return;
        let cost = 0;
        for (const row of ingredients.children) {
            const [quantity, unitCost] = row.querySelectorAll('input');
            cost += quantity.valueAsNumber * unitCost.valueAsNumber;
        }
        const sellingPrice = foodForm.elements.selling_price.valueAsNumber;
        const percentage = cost / sellingPrice * 100;
        if (!Number.isFinite(cost) || !Number.isFinite(percentage)) {
            result.textContent = 'Enter valid ingredient costs and a positive selling price.';
            return;
        }
        result.textContent = [
            'Total ingredient cost: ' + formatNumber(cost),
            'Food cost percentage: ' + formatNumber(percentage) + '%',
            'Selling price minus ingredient cost: ' + formatNumber(sellingPrice - cost),
        ].join('\n');
    });
}

if (priceForm) {
    priceForm.querySelector('button[type=submit]').disabled = false;
    const result = priceForm.querySelector('output');
    priceForm.addEventListener('input', () => { result.textContent = ''; });
    priceForm.addEventListener('submit', event => {
        event.preventDefault();
        if (!priceForm.reportValidity()) return;
        const cost = priceForm.elements.food_cost.valueAsNumber;
        const percentage = priceForm.elements.target_percentage.valueAsNumber;
        const price = cost / (percentage / 100);
        result.textContent = Number.isFinite(price) && price > 0
            ? 'Suggested selling price: ' + formatNumber(price)
            : 'Enter a positive food cost and a target percentage between 0.01 and 100.';
    });
}
