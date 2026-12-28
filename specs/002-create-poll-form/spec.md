# Feature Specification: Create Poll Form

**Feature Branch**: `002-create-poll-form`

**Created**: 2026-12-27

**Status**: Draft

**Input**: User description: "New Feature Phase : Create UI for Creating polls and options and votes i need first : instal livewire library second to create Livewire Component UI has two properties : title options = [''] and the reder has header Text Create Poll and input text related to title prop and button to add optipon to array using action on Component and dynamic options under add Option button each option has label and input text related to element option and remove button to remove element option make the UI the same as picture"

**UI Reference**: The picture supplied with the description shows, from top to bottom: a "Create Poll" heading; a "POLL TITLE" label above a full-width text input; a compact "Add Option" button; and an "OPTION 1" label above a text input (showing the typed value "First") with a "Remove" button to its right on the same row.

## User Scenarios & Testing *(mandatory)*

### User Story 1 - Open the Create Poll Form and Enter a Title (Priority: P1)

A visitor who wants to make a poll opens the application, sees the "Create Poll" form laid out as in the reference picture, and types the poll title. One empty option is already waiting below the "Add Option" button.

**Why this priority**: The form itself is the foundation. Without it there is nowhere to add or remove options.

**Independent Test**: Open the application, confirm the heading, title field, "Add Option" button, and one empty "Option 1" row are shown, then type a title and confirm the form keeps it.

**Acceptance Scenarios**:

1. **Given** a visitor opens the application, **When** the page loads, **Then** they see, in this order, the "Create Poll" heading, the "Poll Title" label and an empty title field, the "Add Option" button, and one option row labelled "Option 1" with an empty field and a "Remove" button.
2. **Given** the form is shown, **When** the visitor types a poll title, **Then** the field shows the typed text and the form holds that value as the poll title.

---

### User Story 2 - Add Options (Priority: P2)

The visitor adds as many choices as the poll needs by pressing "Add Option" and typing into each new field.

**Why this priority**: A poll needs several choices, and the number is not known in advance.

**Independent Test**: Press "Add Option" twice, type a different value in each of the three fields, and confirm three numbered rows keep their own values.

**Acceptance Scenarios**:

1. **Given** the form shows one option containing "First", **When** the visitor presses "Add Option", **Then** an empty row labelled "Option 2" appears below "Option 1", and "Option 1" still contains "First".
2. **Given** the visitor has entered a title, **When** they press "Add Option", **Then** the title is unchanged and the page does not reload.
3. **Given** several option rows, **When** the visitor types in one of them, **Then** only that option's value changes.

---

### User Story 3 - Remove Options (Priority: P3)

The visitor removes a choice they no longer want using the "Remove" button on its row.

**Why this priority**: Correcting mistakes matters, but only after options can be added.

**Independent Test**: With options "First", "Second", and "Third", remove "Second" and confirm "First" and "Third" remain, labelled "Option 1" and "Option 2".

**Acceptance Scenarios**:

1. **Given** options "First", "Second", and "Third", **When** the visitor presses "Remove" beside "Second", **Then** only that row disappears, the other values are kept in their original order, and the labels are renumbered 1 and 2.
2. **Given** only one option row, **When** the visitor presses its "Remove" button, **Then** no option rows are shown and the title and "Add Option" button remain.
3. **Given** no option rows, **When** the visitor presses "Add Option", **Then** an empty row labelled "Option 1" appears.

---

### Edge Cases

- Removing a row in the middle must not shift a removed or neighbouring value into the wrong field.
- Removing all options is allowed; a minimum option count is not enforced until polls can be saved.
- There is no maximum number of options in this phase.
- Empty and duplicate option values are allowed while editing; they are checked only when saving is introduced.
- Pressing Enter in a text field must not reload the page or lose entered values; it adds an empty option, the same as "Add Option".
- Reloading the page resets the form to an empty title and one empty option, because nothing is saved in this phase.

## Requirements *(mandatory)*

### Functional Requirements

- **FR-001**: The project MUST have Livewire installed and working before the form is built.
- **FR-002**: The application's home page MUST show the create poll form under the heading "Create Poll".
- **FR-003**: The form MUST provide a single-line text field labelled "Poll Title", bound to the poll title.
- **FR-004**: The form MUST start with an empty title and exactly one empty option.
- **FR-005**: The form MUST provide an "Add Option" button, placed below the title field, that appends one empty option to the end of the list.
- **FR-006**: Options MUST be listed below the "Add Option" button, each with a label "Option N" (N starting at 1 in display order), a single-line text field bound to that option, and a "Remove" button.
- **FR-007**: Pressing "Remove" MUST remove only that row's option, keep the remaining values and their order, and renumber the labels.
- **FR-008**: Adding and removing options MUST happen without a full page reload and without losing the title or other option values.
- **FR-009**: The layout MUST match the reference picture: labels shown in uppercase above their fields, a full-width title field, a compact bordered "Add Option" button on its own line, and each option field sharing its row with its "Remove" button.
- **FR-010**: This phase MUST NOT save polls, options, or votes, and MUST NOT include a submit button or any voting screen.

### Key Entities

- **Poll draft**: The unsaved form contents: one title and an ordered list of option values. It is separate from the stored Poll and Option records delivered in Phase 1.

## Success Criteria *(mandatory)*

### Measurable Outcomes

- **SC-001**: A first-time visitor can enter a title and three options in under 1 minute without instructions.
- **SC-002**: Each add or remove action is visible within 1 second under normal local conditions.
- **SC-003**: Across 10 consecutive add and remove actions, no entered value is lost or moved to the wrong option.
- **SC-004**: A side-by-side comparison with the reference picture shows the same elements, order, wording, and row arrangement.

## Assumptions

- "Votes" in the description refers to the wider roadmap. The detailed request covers only the title and option fields, so saving the poll and voting are left to later phases.
- "The same as picture" covers layout, wording, and general styling; pixel-exact fonts and spacing are not required. The "First" text in the picture is an example typed value, not a default.
- No sign-in is required to use the form.
- The existing page layout and its shared styles are reused. The "Create Poll" heading replaces the current placeholder heading.
- Implementation constraints given by the request, to be carried into planning: a Livewire component with two properties, `title` and `options` (initial value `['']`), with adding and removing options handled by component actions.
- Project constitution constraints apply: no custom JavaScript, and the acceptance scenarios are covered by automated tests.
- This phase combines the constitution's suggested foundation step (install Livewire) with the form part of the later poll and option steps; that sequence is explicitly non-binding.
