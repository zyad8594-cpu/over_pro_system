interface User {
    id: number;
    name: string;
    email: string;
}

export class ApiService {
    private baseUrl: string = '/api';

    async getUsers(): Promise<User[]> {
        try {
            const response = await window.axios.get(`${this.baseUrl}/users`);
            return response.data;
        } catch (error) {
            console.error('Error fetching users:', error);
            return [];
        }
    }

    async createUser(user: Omit<User, 'id'>): Promise<User | null> {
        try {
            const response = await window.axios.post(`${this.baseUrl}/users`, user);
            return response.data;
        } catch (error) {
            console.error('Error creating user:', error);
            return null;
        }
    }
}
