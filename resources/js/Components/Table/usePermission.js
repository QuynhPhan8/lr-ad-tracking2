import { usePage } from '@inertiajs/vue3';
import { computed } from 'vue';

export function usePermission() {
    const page = usePage();

    const user = computed(() => page.props.auth?.user);

    const userRoles = computed(() => user.value?.roles ?? []);

    const hasRole = (roles) => {
        if (!Array.isArray(roles)) {
            roles = [roles];
        }

        return roles.some(role => userRoles.value.includes(role));
    };

    return {
        user,
        userRoles,
        hasRole,
    };
}