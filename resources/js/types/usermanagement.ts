export type UserRoles = 'Admin' | 'Doctor' | 'Secretary';

export interface User {
    id: number;
    name: string;
    email: string;
    password: string;
    role: UserRoles;
}

export interface UserForm {
    name: string;
    email: string;
    password: string;
    role: UserRoles;
}
