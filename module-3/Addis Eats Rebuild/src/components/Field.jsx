function Field({
  label,
  name,
  type = "text",
  value,
  onChange,
  required = true,
}) {
  return (
    <div className="form-field">
      <label htmlFor={name}>{label}</label>

      <input
        id={name}
        name={name}
        type={type}
        value={value}
        onChange={onChange}
        required={required}
      />
    </div>
  );
}

export default Field;