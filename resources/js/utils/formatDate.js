export default function formatDate(value) {
    if (!value) return '-';

    try {
        const d = new Date(value);
        return d.toLocaleDateString('fr-FR', {
            year: 'numeric',
            month: 'long',
            day: '2-digit',
        });
    } catch (e) {
        return value;
    }
}
