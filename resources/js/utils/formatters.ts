export function formatCurrency(amount: number, currency: string = 'SAR'): string {
    return new Intl.NumberFormat('ar-SA', {
        style: 'currency',
        currency: currency
    }).format(amount);
}

export function formatDate(date: Date): string {
    return new Intl.DateTimeFormat('ar-SA').format(date);
}
