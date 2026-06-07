import AdminLayout from '@/layouts/admin-layout';
import { router } from '@inertiajs/react';
import type { BreadcrumbItem } from '@/types';

interface Role {
    name: string;
}

interface User {
    id: number;
    name: string;
    roles: Role[];
}

const breadcrumbs: BreadcrumbItem[] = [
    { title: 'Корисници', href: '/users' },
];

export default function UsersIndex({ users }: { users: User[] }) {
    
    const setAs = (id: number) => {
        router.put(`/users/${id}/set-as`);
    };

    return (
        <AdminLayout breadcrumbs={breadcrumbs}>
            <table>
                <thead>
                    <tr>
                        <th>Корисник</th>
                        <th>isEditor</th>
                    </tr>
                </thead>
                <tbody>
                    {users.length === 0 ? (
                        <tr>
                            <td colSpan={2}>Нема регистрирани корисници.</td>
                        </tr>
                    ) : (
                        users.map((u) => (
                            <tr key={u.id}>
                                <td>{u.name}</td>
                                <td>
                                    <button onClick={() => setAs(u.id)}>
                                        {u.roles.some(r => r.name === 'editor')
                                            ? 'Избриши од уредници'
                                            : 'Назначи за уредник'}
                                    </button>
                                </td>
                            </tr>
                        ))
                    )}
                </tbody>
            </table>
        </AdminLayout>
    );
}