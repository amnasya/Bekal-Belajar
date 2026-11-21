import Sortable from 'sortablejs';

/** Worksheet builder: pick questions from the bank, order them (drag or arrows). */
export default function worksheetBuilder({ selected }) {
    return {
        selected,   // [{ id, body, meta }]

        init() {
            const list = this.$refs.selectedList;
            Sortable.create(list, {
                animation: 150,
                handle: '[data-handle]',
                onEnd: (evt) => {
                    const { oldIndex, newIndex, item } = evt;
                    if (oldIndex === newIndex) return;
                    // hand the DOM back to Alpine, then reorder the data
                    // Sortable's indices skip the x-for <template>, so count without it
                    const rest = [...list.children].filter((el) => el !== item && el.tagName !== 'TEMPLATE');
                    list.insertBefore(item, rest[oldIndex] ?? null);
                    const order = [...this.selected];
                    const [moved] = order.splice(oldIndex, 1);
                    order.splice(newIndex, 0, moved);
                    this.selected = order;
                },
            });
        },

        has(id) { return this.selected.some((q) => q.id === id); },

        toggle(question) {
            this.selected = this.has(question.id)
                ? this.selected.filter((q) => q.id !== question.id)
                : [...this.selected, question];
        },

        move(i, delta) {
            const j = i + delta;
            if (j < 0 || j >= this.selected.length) return;
            const order = [...this.selected];
            [order[i], order[j]] = [order[j], order[i]];
            this.selected = order;
        },
    };
}
