const shortDateFmt = new Intl.DateTimeFormat('uk-UA', {
  day: 'numeric',
  month: 'short',
  year: 'numeric',
})

const longDateFmt = new Intl.DateTimeFormat('uk-UA', {
  day: 'numeric',
  month: 'long',
  year: 'numeric',
})

const dateTimeFmt = new Intl.DateTimeFormat('uk-UA', {
  day: 'numeric',
  month: 'long',
  year: 'numeric',
  hour: '2-digit',
  minute: '2-digit',
})

const amountFmt = new Intl.NumberFormat('uk-UA', {
  minimumFractionDigits: 2,
  maximumFractionDigits: 2,
})

export function useFormatters() {
  const formatDate = (d: string) => shortDateFmt.format(new Date(d))
  const formatDateLong = (d: string) => longDateFmt.format(new Date(d))
  const formatDateTime = (d: string) => dateTimeFmt.format(new Date(d))
  const formatAmount = (a: string) => amountFmt.format(parseFloat(a))

  return { formatDate, formatDateLong, formatDateTime, formatAmount }
}
