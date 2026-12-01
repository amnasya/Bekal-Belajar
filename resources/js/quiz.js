import Sortable from 'sortablejs';

/**
 * Quiz player: one question per screen, instant feedback from quiz.answer,
 * all responses sent once to quiz.finish at the end.
 */
export default function quiz({ questions, answerUrl, finishUrl, retry }) {
    return {
        questions,
        index: 0,
        responses: {},          // question id -> response
        submitted: {},          // question id -> response frozen when "Periksa jawaban" was pressed
        rightOrder: {},         // matching: question id -> right items in current order
        feedback: null,         // { correct, explanation, answer_text }
        checking: false,
        summary: null,          // { correct, total, stars, saved, new_badges: [{ key, name, description }] }
        error: null,

        init() {
            this.questions.forEach((q) => {
                if (q.type === 'matching') this.rightOrder[q.id] = [...q.right];
            });
            this.$nextTick(() => this.mountSortable());
        },

        get current() { return this.questions[this.index]; },
        get isLast() { return this.index === this.questions.length - 1; },
        get progress() { return Math.round(((this.index + (this.feedback ? 1 : 0)) / this.questions.length) * 100); },

        hasResponse() {
            const q = this.current;
            if (q.type === 'matching') return true;
            const r = this.responses[q.id];
            if (q.type === 'short_answer') return typeof r === 'string' && r.trim() !== '';
            return r !== undefined && r !== null;
        },

        choose(value) {
            if (this.feedback) return;
            this.responses[this.current.id] = value;
        },

        responseFor(q) {
            if (q.type === 'matching') {
                const map = {};
                q.left.forEach((left, i) => { map[left] = this.rightOrder[q.id][i]; });
                return map;
            }
            return this.responses[q.id] ?? null;
        },

        async check() {
            if (!this.hasResponse() || this.checking) return;
            this.checking = true;
            this.error = null;
            const response = this.responseFor(this.current);
            try {
                const { data } = await window.axios.post(answerUrl, {
                    question_id: this.current.id,
                    response,
                });
                // what was graded is what gets saved: later drags cannot change it
                this.submitted[this.current.id] = response;
                this.feedback = data;
            } catch (e) {
                this.error = 'Jawaban belum terkirim. Periksa koneksi lalu coba lagi.';
            } finally {
                this.checking = false;
            }
        },

        async next() {
            if (!this.isLast) {
                this.index++;
                this.feedback = null;
                this.$nextTick(() => {
                    this.mountSortable();
                    this.$refs.question?.focus();
                });
                return;
            }
            await this.finish();
        },

        async finish() {
            this.checking = true;
            this.error = null;
            try {
                const { data } = await window.axios.post(finishUrl, {
                    answers: this.questions.map((q) => ({
                        question_id: q.id,
                        response: q.id in this.submitted ? this.submitted[q.id] : this.responseFor(q),
                    })),
                    retry,
                });
                this.summary = data;
            } catch (e) {
                this.error = 'Hasil belum tersimpan. Periksa koneksi lalu tekan lagi.';
            } finally {
                this.checking = false;
            }
        },

        mountSortable() {
            const q = this.current;
            if (!q || q.type !== 'matching') return;
            const list = this.$root.querySelector(`[data-sortable="${q.id}"]`);
            if (!list || list._sortable) return;
            list._sortable = Sortable.create(list, {
                animation: 150,
                disabled: false,
                filter: 'button',
                preventOnFilter: false,
                onEnd: (evt) => {
                    const { oldIndex, newIndex, item } = evt;
                    // put the node back where Alpine's x-for expects it (Sortable's indices skip the <template>)
                    const rest = [...list.children].filter((el) => el !== item && el.tagName !== 'TEMPLATE');
                    list.insertBefore(item, rest[oldIndex] ?? null);
                    // the same <ol> serves consecutive matching questions: read which one is on screen now,
                    // and never change an answer that has already been checked
                    const id = Number(list.dataset.sortable);
                    if (oldIndex === newIndex || this.feedback || !this.rightOrder[id]) return;
                    const order = [...this.rightOrder[id]];
                    const [moved] = order.splice(oldIndex, 1);
                    order.splice(newIndex, 0, moved);
                    this.rightOrder[id] = order;
                },
            });
        },

        // keyboard alternative to dragging: move an item up or down
        move(q, i, delta) {
            if (this.feedback) return;
            const order = [...this.rightOrder[q.id]];
            const j = i + delta;
            if (j < 0 || j >= order.length) return;
            [order[i], order[j]] = [order[j], order[i]];
            this.rightOrder[q.id] = order;
        },

        restart() {
            window.location.reload();
        },
    };
}
