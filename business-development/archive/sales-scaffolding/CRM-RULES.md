# Lightweight CRM and Commercial Pipeline

## Current Purpose

This directory defines a minimal pipeline structure for early research and future selling. It is not a CRM application.

`pipeline-template.csv` is a header-only schema. Do not enter live contacts into the committed template. Before storing real names, email addresses, phone numbers, conversation notes, or other personal information, decide whether this repository is an approved private location. Git history is not an appropriate place for data that may need to be corrected or deleted.

## Pipeline

> ACCOUNT -> CONTACT -> QUALIFIED -> OUTREACH -> RESPONSE -> CONVERSATION -> OPPORTUNITY -> PROPOSAL -> WON / LOST -> FOLLOW-UP / REFERRAL

Use only these stage values:

| Stage | Minimum evidence to use the stage |
| --- | --- |
| `ACCOUNT` | A relevant organization has been identified and a public source is recorded. |
| `CONTACT` | A relevant person or role has been identified from a public source; no guessed contact details. |
| `QUALIFIED` | Evidence of a relevant need, activity, or fit has been captured and reviewed against current qualification criteria. |
| `OUTREACH` | An approved external message has actually been sent and its date recorded. Research alone is not outreach. |
| `RESPONSE` | A reply or other attributable response has been received. |
| `CONVERSATION` | A substantive two-way exchange or scheduled/completed sales conversation exists. |
| `OPPORTUNITY` | A real potential engagement has an evidenced need, a plausible buyer, a timeframe or next step, and enough information to assess further. Budget may remain unknown. |
| `PROPOSAL` | A defined scope and price have been formally submitted. |
| `WON` | The client has accepted under the agreed commercial process. Record value and next delivery action. |
| `LOST` | The opportunity is closed without a sale. Record the evidenced reason or `Unknown`; do not guess. |
| `FOLLOW_UP` | A future-dated, purposeful reactivation or follow-up action has been agreed or scheduled. |
| `REFERRAL` | A referral or introduction has been requested, offered, or received and its status is recorded. |

## Data Rules

- Use one row per active account-contact-opportunity combination during this lightweight phase.
- Use stable IDs such as `PIPE-0001`; do not reuse IDs.
- Use ISO dates (`YYYY-MM-DD`).
- Cite a public source for account, role, and qualification evidence.
- Leave unknown values blank or use `Unknown` where the field permits it; do not invent data.
- `estimated_value_aud` remains blank until supported by a buyer statement, a scoped estimate, or a proposal.
- Every active row should have a specific `next_action`, owner, and due date.
- Update the stage only when its minimum evidence exists.
- Record factual activity separately from interpretations in `notes`.
- Review active records at least weekly once live selling begins.

## Storage Before Live Use

The committed CSV is a schema, not the live database. Create an approved private storage location before adding personal or commercially sensitive information. The eventual storage decision should address access, backups, correction/deletion, and who may update each field.
