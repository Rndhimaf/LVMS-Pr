import AppLayout from '@/layouts/app-layout';
import { Head } from '@inertiajs/react';
import { type BreadcrumbItem } from '@/types';
import dashboard from '@/routes/dashboard';

// Breadcrumbs untuk navigasi
const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Database',
        href: dashboard.database().url, 
    },
];

export default function Database() {
    return (
        <AppLayout breadcrumbs={breadcrumbs}>
            <Head title="Database" />
            <div className="p-4">
                
            </div>
        </AppLayout>
    );
}