export class ExampleComponent {
    private element: HTMLElement;

    constructor() {
        this.element = document.getElementById('app') as HTMLElement;
    }

    init(): void {
        if (this.element) {
            this.element.innerHTML = 'Hello from TypeScript!';
        }
    }

    // دالة بأسلوب TypeScript
    public calculateSum(a: number, b: number): number {
        return a + b;
    }
}
