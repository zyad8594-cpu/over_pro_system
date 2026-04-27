export class Calculator {
    private result: number = 0;

    constructor() {
        this.result = 0;
    }

    public init(): void {
        const button = document.getElementById('calculate-btn');
        if (button) {
            button.addEventListener('click', () => this.calculate());
        }
    }

    private calculate(): void {
        const input1 = document.getElementById('num1') as HTMLInputElement;
        const input2 = document.getElementById('num2') as HTMLInputElement;
        const resultDiv = document.getElementById('result');

        if (input1 && input2 && resultDiv) {
            const num1: number = parseFloat(input1.value);
            const num2: number = parseFloat(input2.value);

            this.result = this.add(num1, num2);
            resultDiv.textContent = `النتيجة: ${this.result}`;
        }
    }

    public add(a: number, b: number): number {
        return a + b;
    }

    public subtract(a: number, b: number): number {
        return a - b;
    }
}
