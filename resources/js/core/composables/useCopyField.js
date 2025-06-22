import { computed } from "vue"

export function useCopyField(form, fieldName) {
    const copyToAll = (sourceIndex) => {
        const sourceValue = form.copies[sourceIndex][fieldName]
        form.copies.forEach((copy, idx) => {
            if (idx !== sourceIndex) {
                copy[fieldName] = sourceValue
            }
        })
    }

    const copyToAbove = (sourceIndex) => {
        const sourceValue = form.copies[sourceIndex][fieldName]
        for (let i = 0; i < sourceIndex; i++) {
            form.copies[i][fieldName] = sourceValue
        }
    }

    const copyToBelow = (sourceIndex) => {
        const sourceValue = form.copies[sourceIndex][fieldName]
        for (let i = sourceIndex + 1; i < form.copies.length; i++) {
            form.copies[i][fieldName] = sourceValue
        }
    }

    return {
        copyToAll,
        copyToAbove,
        copyToBelow,
    }
}
