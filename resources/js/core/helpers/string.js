function secureRandomInt(max) {
    if (max <= 0 || !Number.isFinite(max)) {
        throw new Error("max must be a positive finite number")
    }

    var cryptoObj =
        (typeof globalThis !== "undefined" && globalThis.crypto) ||
        (typeof window !== "undefined" && window.crypto) ||
        (typeof self !== "undefined" && self.crypto)

    if (cryptoObj && typeof cryptoObj.getRandomValues === "function") {
        // Browser or WebCrypto-compatible environment
        var array = new Uint32Array(1)
        var limit = Math.floor(0xffffffff / max) * max
        var random
        do {
            cryptoObj.getRandomValues(array)
            random = array[0]
        } while (random >= limit)
        return random % max
    }

    // Fallback for Node.js without globalThis.crypto
    try {
        // eslint-disable-next-line @typescript-eslint/no-var-requires
        var nodeCrypto = require("crypto")
        var limitNode = Math.floor(0xffffffff / max) * max
        var randomNode
        do {
            randomNode = nodeCrypto.randomBytes(4).readUInt32BE(0)
        } while (randomNode >= limitNode)
        return randomNode % max
    } catch (e) {
        // Ultimate fallback: not cryptographically secure
        return Math.floor(Math.random() * max)
    }
}

function secureShuffleArray(arr) {
    for (var i = arr.length - 1; i > 0; i--) {
        var j = secureRandomInt(i + 1)
        var tmp = arr[i]
        arr[i] = arr[j]
        arr[j] = tmp
    }
    return arr
}

export function random(length) {
    var result = ""
    var characters =
        "ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789"
    var charactersLength = characters.length
    for (var i = 0; i < length; i++) {
        result += characters.charAt(secureRandomInt(charactersLength))
    }
    return result
}

export function simpleNumericPassword(length) {
    var result = ""
    for (var i = 0; i < length; i++) {
        result += secureRandomInt(10)
    }
    return result
}

export function simplePassword(length) {
    return random(length)
}

export function strongPassword(length) {
    var lowercaseCharset = "abcdefghijklmnopqrstuvwxyz"
    var uppercaseCharset = "ABCDEFGHIJKLMNOPQRSTUVWXYZ"
    var digitCharset = "0123456789"
    var specialCharset = "!@#$%^&*()_+~`|}{[]:;?><,./-="

    var password = ""

    password += lowercaseCharset[secureRandomInt(lowercaseCharset.length)]
    password += uppercaseCharset[secureRandomInt(uppercaseCharset.length)]
    password += digitCharset[secureRandomInt(digitCharset.length)]
    password += specialCharset[secureRandomInt(specialCharset.length)]

    var remainingLength = length - 4

    var allCharset =
        lowercaseCharset + uppercaseCharset + digitCharset + specialCharset

    for (var i = 0; i < remainingLength; i++) {
        password += allCharset[secureRandomInt(allCharset.length)]
    }

    var passwordArray = password.split("")
    secureShuffleArray(passwordArray)
    password = passwordArray.join("")

    return password
}

export function toBoolean(value) {
    if (typeof value === "number") {
        return value ? true : false
    } else if (typeof value === "string") {
        if (!value) {
            return false
        }
        return value.toLowerCase() === "false" ? false : true
    }
    return value
}

export function nl2br(str, replaceMode, isXhtml) {
    var breakTag = isXhtml ? "<br />" : "<br>"
    var replaceStr = replaceMode ? "$1" + breakTag : "$1" + breakTag + "$2"
    return (str + "").replace(/([^>\r\n]?)(\r\n|\n\r|\r|\n)/g, replaceStr)
}

export function br2nl(str, replaceMode) {
    var replaceStr = replaceMode ? "\n" : ""
    return str.replace(/<\s*\/?br\s*[\/]?>/gi, replaceStr)
}
