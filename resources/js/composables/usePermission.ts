import { usePage } from '@inertiajs/vue3';

const usePermission = () => {
    const page = usePage();
    const userRole = page.props.auth.user.role;

    const getRole = () => userRole;

    const isAdmin = () => userRole === 'Admin';

    const isDoctor = () => userRole === 'Doctor';

    const isSecretary = () => userRole === 'Secretary';

    return { getRole, isAdmin, isDoctor, isSecretary };
};

export default usePermission;
